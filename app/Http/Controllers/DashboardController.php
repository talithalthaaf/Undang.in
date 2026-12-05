<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Wedding;

class DashboardController extends Controller
{
    private function firstTwoWords(string $text): string
    {
        $clean = preg_replace('/\s+/', ' ', str_replace(',', ' ', trim($text)));
        $parts = array_values(array_filter(preg_split('/\s+/', trim($clean))));

        return implode(' ', array_slice($parts, 0, 2));
    }

    private function formatCoupleName(?Wedding $weddingModel, ?string $fallbackUserName = null): string
    {
        if (!$weddingModel) {
            $cleanUser = trim((string) $fallbackUserName);
            return $cleanUser !== '' ? $this->firstTwoWords($cleanUser) : '';
        }

        $rawCouple = $weddingModel->couple_name
            ?? trim(($weddingModel->groom_name ?? '') . ' & ' . ($weddingModel->bride_name ?? ''), " &\t\n\r\0\x0B");

        if ($rawCouple === '') {
            $cleanUser = trim((string) $fallbackUserName);
            return $cleanUser !== '' ? $this->firstTwoWords($cleanUser) : '';
        }

        $sides = preg_split('/\s*&\s*|\s+dan\s+/i', $rawCouple);
        $shortSides = array_values(array_filter(array_map(
            fn ($side) => $this->firstTwoWords((string) $side),
            $sides
        )));

        return !empty($shortSides) ? implode(' & ', $shortSides) : '';
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $weddingModel = $user ? Wedding::where('user_id', $user->id)->first() : null;

        $rawDate = $weddingModel?->resepsi_date
            ?? $weddingModel?->event_date
            ?? $weddingModel?->wedding_date
            ?? $weddingModel?->akad_date
            ?? null;

        $timeText = '';
        if (!empty($weddingModel?->resepsi_start_time)) {
            $start = Carbon::parse($weddingModel->resepsi_start_time)->format('H.i');
            $end   = !empty($weddingModel?->resepsi_end_time)
                ? ' - ' . Carbon::parse($weddingModel->resepsi_end_time)->format('H.i')
                : '';
            $timeText = " pukul {$start}{$end} WIB";
        }

        $formattedDate = $rawDate
            ? Carbon::parse($rawDate)->locale('id')->translatedFormat('l, d F Y') . $timeText
            : '';

        $wedding = (object) [
            'has_wedding' => (bool) $weddingModel,
            'couple_name' => $this->formatCoupleName($weddingModel, $user?->name),
            'event_date'  => $formattedDate,
        ];

        $makeInitials = function (string $name): string {
            $words = array_values(array_filter(preg_split('/\s+/', trim($name))));
            if (count($words) >= 2) {
                return strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
            }
            return strtoupper(mb_substr($name, 0, 2));
        };

        // 1. Data RSVP (difilter per wedding_id kalau user punya wedding)
        $rsvpRows = $weddingModel
            ? DB::table('rsvps')->where('wedding_id', $weddingModel->id)->orderByDesc('created_at')->get()
            : collect();

        $totalKonfirmasi = $rsvpRows->count();
        $tamuHadir       = $rsvpRows->where('status_kehadiran', 'hadir')->count();
        $berhalangan     = $rsvpRows->where('status_kehadiran', 'tidak_hadir')->count();
        $totalPaxHadir   = (int) $rsvpRows->where('status_kehadiran', 'hadir')->sum('jumlah_tamu');

        $persenHadir = $totalKonfirmasi > 0 ? round(($tamuHadir / $totalKonfirmasi) * 100) : 0;
        $persenAbsen = $totalKonfirmasi > 0 ? (100 - $persenHadir) : 0;

        $rsvpSlice = $request->boolean('all_rsvps') ? $rsvpRows : $rsvpRows->take(5);
        $recentRsvps = $rsvpSlice->map(function ($row) use ($makeInitials) {
            $isHadir = $row->status_kehadiran === 'hadir';
            return (object) [
                'id'       => $row->id,
                'initial'  => $makeInitials($row->nama_tamu),
                'name'     => $row->nama_tamu,
                'relation' => 'Tamu Undangan',
                'status'   => $isHadir ? 'hadir' : 'tidak_hadir',
                'pax'      => $isHadir ? $row->jumlah_tamu : 0,
            ];
        });

        // 2. Data Ucapan (difilter per wedding_id kalau user punya wedding)
        $pinnedIds = session('pinned_wishes', []);
        $wishRows = $weddingModel
            ? DB::table('guestbooks')->where('wedding_id', $weddingModel->id)->orderByDesc('created_at')->get()
            : collect();

        $totalPesan = $wishRows->count();

        $recentWishes = $wishRows->map(function ($row) use ($pinnedIds, $makeInitials) {
            return (object) [
                'id'        => $row->id,
                'initials'  => $makeInitials($row->nama_tamu),
                'sender'    => $row->nama_tamu,
                'time_ago'  => $row->created_at ? Carbon::parse($row->created_at)->diffForHumans() : 'Baru saja',
                'message'   => $row->ucapan,
                'photo_url' => null,
                'is_pinned' => in_array($row->id, $pinnedIds),
            ];
        })->sortByDesc('is_pinned')->when(!$request->boolean('all_wishes'), fn ($c) => $c->take(2))->values();

        $stats = [
            'total_konfirmasi' => $totalKonfirmasi,
            'tamu_hadir'       => $tamuHadir,
            'persen_hadir'     => $persenHadir,
            'berhalangan'      => $berhalangan,
            'persen_absen'     => $persenAbsen,
            'total_ucapan'     => $totalPesan,
            'total_pax_hadir'  => $totalPaxHadir,
            'total_tanggapan'  => $totalKonfirmasi,
            'total_pesan'      => $totalPesan,
        ];

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'stats'       => $stats,
                'rsvps_html'  => view('components.dashboard.rsvp-table', [
                    'rsvps'          => $recentRsvps,
                    'totalTanggapan' => $stats['total_tanggapan'],
                ])->render(),
                'wishes_html' => $recentWishes->map(fn ($wish) => view('components.dashboard.guestbook-card', compact('wish'))->render())->implode(''),
            ]);
        }

        return view('dashboard', compact('wedding', 'stats', 'recentRsvps', 'recentWishes'));
    }

    public function togglePin($id)
    {
        $wedding = Wedding::where('user_id', Auth::id())->first();
        if (!$wedding) {
            abort(403, 'Data undangan tidak ditemukan.');
        }

        $wish = DB::table('guestbooks')
            ->where('id', $id)
            ->where('wedding_id', $wedding->id)
            ->first();

        if (!$wish) {
            abort(404);
        }

        $pinnedIds = session('pinned_wishes', []);
        $wishId = (int) $wish->id;

        if (in_array($wishId, $pinnedIds)) {
            $pinnedIds = array_values(array_diff($pinnedIds, [$wishId]));
        } else {
            $pinnedIds[] = $wishId;
        }

        session(['pinned_wishes' => $pinnedIds]);

        if (request()->ajax() || request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Status pin ucapan berhasil diperbarui.');
    }

    public function destroyWish($id)
    {
        $wedding = Wedding::where('user_id', Auth::id())->first();
        if (!$wedding) {
            abort(403, 'Data undangan tidak ditemukan.');
        }

        $deleted = DB::table('guestbooks')
            ->where('id', $id)
            ->where('wedding_id', $wedding->id)
            ->delete();

        if (!$deleted) {
            abort(404);
        }

        $pinnedIds = array_values(array_diff(session('pinned_wishes', []), [(int) $id]));
        session(['pinned_wishes' => $pinnedIds]);

        if (request()->ajax() || request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Ucapan tamu berhasil dihapus.');
    }
}