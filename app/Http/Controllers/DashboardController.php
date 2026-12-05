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
            ?? trim(
                ($weddingModel->groom_name ?? '') . ' & ' .
                ($weddingModel->bride_name ?? ''),
                " &\t\n\r\0\x0B"
            );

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
        // 1. Ambil wedding milik akun yang sedang login
        $user = Auth::user();
        $wedding = $user?->wedding;

        if (!$wedding) {
            return redirect()->route('wedding.edit');
        }

        // Format nama pasangan untuk dashboard
        $wedding->couple_name = $this->formatCoupleName($wedding, $user?->name);

        // Format tanggal dan waktu acara (kosongkan jika belum diatur)
        $rawDate = $wedding->resepsi_date
            ?? $wedding->event_date
            ?? $wedding->wedding_date
            ?? $wedding->akad_date
            ?? null;

        $timeText = '';

        if (!empty($wedding->resepsi_start_time)) {
            $start = Carbon::parse($wedding->resepsi_start_time)->format('H.i');

            $end = !empty($wedding->resepsi_end_time)
                ? ' - ' . Carbon::parse($wedding->resepsi_end_time)->format('H.i')
                : '';

            $timeText = " pukul {$start}{$end} WIB";
        }

        $wedding->event_date = $rawDate
            ? Carbon::parse($rawDate)->locale('id')->translatedFormat('l, d F Y') . $timeText
            : '';

        // Session pin dipisahkan berdasarkan wedding
        $pinSessionKey = 'pinned_wishes_' . $wedding->id;
        $pinnedIds = array_map('intval', session($pinSessionKey, []));

        // Helper pembuat inisial nama
        $makeInitials = function (string $name): string {
            $words = array_values(array_filter(
                preg_split('/\s+/', trim($name))
            ));

            if (count($words) >= 2) {
                return strtoupper(
                    mb_substr($words[0], 0, 1) .
                    mb_substr($words[1], 0, 1)
                );
            }

            return strtoupper(mb_substr($name, 0, 2));
        };

        // 2. Ambil RSVP hanya milik wedding yang sedang login
        $rsvpRows = DB::table('rsvps')
            ->where('wedding_id', $wedding->id)
            ->orderByDesc('created_at')
            ->get();

        $totalKonfirmasi = $rsvpRows->count();

        $tamuHadir = $rsvpRows
            ->where('status_kehadiran', 'hadir')
            ->count();

        $berhalangan = $rsvpRows
            ->where('status_kehadiran', 'tidak_hadir')
            ->count();

        $totalPaxHadir = (int) $rsvpRows
            ->where('status_kehadiran', 'hadir')
            ->sum('jumlah_tamu');

        $persenHadir = $totalKonfirmasi > 0
            ? round(($tamuHadir / $totalKonfirmasi) * 100)
            : 0;

        $persenAbsen = $totalKonfirmasi > 0
            ? 100 - $persenHadir
            : 0;

        // Tampilkan 5 RSVP terbaru, atau semua jika diminta
        $rsvpSlice = $request->boolean('all_rsvps')
            ? $rsvpRows
            : $rsvpRows->take(5);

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

        // 3. Ambil guestbook hanya milik wedding yang sedang login
        $wishRows = DB::table('guestbooks')
            ->where('wedding_id', $wedding->id)
            ->orderByDesc('created_at')
            ->get();

        $totalPesan = $wishRows->count();

        $recentWishes = $wishRows
            ->map(function ($row) use ($pinnedIds, $makeInitials) {
                return (object) [
                    'id'        => $row->id,
                    'initials'  => $makeInitials($row->nama_tamu),
                    'sender'    => $row->nama_tamu,
                    'time_ago'  => $row->created_at
                        ? Carbon::parse($row->created_at)->diffForHumans()
                        : 'Baru saja',
                    'message'   => $row->ucapan,
                    'photo_url' => null,
                    'is_pinned' => in_array((int) $row->id, $pinnedIds),
                ];
            })
            ->sortByDesc('is_pinned')
            ->when(
                !$request->boolean('all_wishes'),
                fn ($collection) => $collection->take(2)
            )
            ->values();

        // 4. Statistik khusus wedding yang sedang login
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

        // 5. Respons AJAX untuk refresh dashboard
        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'stats' => $stats,

                'rsvps_html' => view('components.dashboard.rsvp-table', [
                    'rsvps'          => $recentRsvps,
                    'totalTanggapan' => $stats['total_tanggapan'],
                ])->render(),

                'wishes_html' => $recentWishes->isNotEmpty()
    ? $recentWishes
        ->map(fn ($wish) => view(
            'components.dashboard.guestbook-card',
            compact('wish')
        )->render())
        ->implode('')
    : '<div style="background-color: var(--oat-latte); font-family: \'Plus Jakarta Sans\', sans-serif;" class="rounded-2xl p-6 text-center text-xs md:text-sm text-[#6E6F52]">Belum ada ucapan dari tamu.</div>',
            ]);
        }

        return view('dashboard', compact(
            'wedding',
            'stats',
            'recentRsvps',
            'recentWishes'
        ));
    }

    // 6. Pin / Unpin ucapan
    public function togglePin($id)
    {
        $wedding = Auth::user()?->wedding;

        if (!$wedding) {
            abort(404);
        }

        $id = (int) $id;

        // Pastikan ucapan benar-benar milik wedding ini
        $wishExists = DB::table('guestbooks')
            ->where('id', $id)
            ->where('wedding_id', $wedding->id)
            ->exists();

        if (!$wishExists) {
            abort(404);
        }

        $pinSessionKey = 'pinned_wishes_' . $wedding->id;
        $pinnedIds = array_map('intval', session($pinSessionKey, []));

        if (in_array($id, $pinnedIds)) {
            $pinnedIds = array_values(array_diff($pinnedIds, [$id]));
        } else {
            $pinnedIds[] = $id;
        }

        session([$pinSessionKey => $pinnedIds]);

        if (request()->ajax() || request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Status pin ucapan berhasil diperbarui.');
    }

    // 7. Hapus ucapan
    public function destroyWish($id)
    {
        $wedding = Auth::user()?->wedding;

        if (!$wedding) {
            abort(404);
        }

        $id = (int) $id;

        // Hapus hanya jika ucapan milik wedding yang sedang login
        $deleted = DB::table('guestbooks')
            ->where('id', $id)
            ->where('wedding_id', $wedding->id)
            ->delete();

        if (!$deleted) {
            abort(404);
        }

        // Hapus juga ID dari daftar pin wedding tersebut
        $pinSessionKey = 'pinned_wishes_' . $wedding->id;
        $pinnedIds = array_map('intval', session($pinSessionKey, []));

        $pinnedIds = array_values(array_diff($pinnedIds, [$id]));

        session([$pinSessionKey => $pinnedIds]);

        if (request()->ajax() || request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Ucapan tamu berhasil dihapus.');
    }
}