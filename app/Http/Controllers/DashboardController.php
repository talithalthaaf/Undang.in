<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $wedding = (object) [
            'couple_name' => $user ? $user->name : 'Hery & Dhika',
            'event_date'  => 'Sabtu, 22 Agustus 2026',
        ];

        $hasRsvpTable = true;
        $hasGuestbookTable = true;

        // Helper pembuat inisial nama otomatis (misal: "Raka Pratama" -> "RP")
        $makeInitials = function (string $name): string {
            $words = preg_split('/\s+/', trim($name));
            if (count($words) >= 2) {
                return strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
            }
            return strtoupper(mb_substr($name, 0, 2));
        };

        // 1. Data RSVP dari tabel 'rsvps' (atau fallback dummy jika masih kosong)
        if ($hasRsvpTable && DB::table('rsvps')->exists()) {
            $rsvpRows = DB::table('rsvps')->orderByDesc('created_at')->get();

            $totalKonfirmasi = $rsvpRows->count();
            $tamuHadir       = $rsvpRows->where('status_kehadiran', 'hadir')->count();
            $berhalangan     = $rsvpRows->where('status_kehadiran', 'tidak_hadir')->count();
            $totalPaxHadir   = $rsvpRows->where('status_kehadiran', 'hadir')->sum('jumlah_tamu');

            $persenHadir = $totalKonfirmasi > 0 ? round(($tamuHadir / $totalKonfirmasi) * 100) : 0;
            $persenAbsen = $totalKonfirmasi > 0 ? (100 - $persenHadir) : 0;

            $recentRsvps = $rsvpQueryRows = $request->boolean('all_rsvps') ? $rsvpRows : $rsvpRows->take(5);
            $recentRsvps = $rsvpQueryRows->map(function ($row) use ($makeInitials) {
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
        } else {
            // Fallback dummy selama tabel rsvps belum diisi data
            $totalKonfirmasi = 96;
            $tamuHadir       = 84;
            $berhalangan     = 12;
            $totalPaxHadir   = 162;
            $persenHadir     = 88;
            $persenAbsen     = 12;

            $recentRsvps = collect([
                (object) ['id' => 1, 'initial' => 'RP', 'name' => 'Raka Pratama', 'relation' => 'Teman Kuliah', 'status' => 'hadir', 'pax' => 2],
                (object) ['id' => 2, 'initial' => 'NP', 'name' => 'Nadia Putri', 'relation' => 'Rekan Kerja', 'status' => 'hadir', 'pax' => 1],
                (object) ['id' => 3, 'initial' => 'DS', 'name' => 'Dimas Saputra', 'relation' => 'Keluarga Mempelai', 'status' => 'tidak_hadir', 'pax' => 0],
                (object) ['id' => 4, 'initial' => 'AL', 'name' => 'Ayu Lestari', 'relation' => 'Sahabat SMA', 'status' => 'hadir', 'pax' => 3],
            ])->when(!$request->boolean('all_rsvps'), fn ($c) => $c->take(3));
        }

        // 2. Data Ucapan dari tabel 'guestbooks' (atau fallback dummy jika masih kosong)
        $pinnedIds = session('pinned_wishes', []);

        if ($hasGuestbookTable && DB::table('guestbooks')->exists()) {
            $wishRows   = DB::table('guestbooks')->orderByDesc('created_at')->get();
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
        } else {
            // Fallback dummy selama tabel guestbooks belum diisi data
            $totalPesan = 48;

            $recentWishes = collect([
                (object) [
                    'id'        => 1,
                    'initials'  => 'RP',
                    'sender'    => 'Raka Pratama',
                    'time_ago'  => '10 menit lalu',
                    'message'   => 'Selamat menempuh hidup baru! Semoga menjadi keluarga yang sakinah, mawaddah, warahmah.',
                    'photo_url' => null,
                    'is_pinned' => in_array(1, $pinnedIds),
                ],
                (object) [
                    'id'        => 2,
                    'initials'  => 'NP',
                    'sender'    => 'Nadia Putri',
                    'time_ago'  => '1 jam lalu',
                    'message'   => 'Happy wedding! Lancar sampai hari H ya, nggak sabar ketemu di acara!',
                    'photo_url' => null,
                    'is_pinned' => in_array(2, $pinnedIds),
                ],
                (object) [
                    'id'        => 3,
                    'initials'  => 'AL',
                    'sender'    => 'Ayu Lestari',
                    'time_ago'  => '3 jam lalu',
                    'message'   => 'Turut berbahagia untuk kalian berdua! Semoga langgeng sampai kakek nenek.',
                    'photo_url' => null,
                    'is_pinned' => in_array(3, $pinnedIds),
                ],
            ])->sortByDesc('is_pinned')->when(!$request->boolean('all_wishes'), fn ($c) => $c->take(2))->values();
        }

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
        $pinnedIds = session('pinned_wishes', []);
        $id = (int) $id;

        if (in_array($id, $pinnedIds)) {
            $pinnedIds = array_values(array_diff($pinnedIds, [$id]));
        } else {
            $pinnedIds[] = $id;
        }

        session(['pinned_wishes' => $pinnedIds]);

        if (request()->ajax() || request()->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Status pin ucapan berhasil diperbarui.');
    }

    public function destroyWish($id)
{
    DB::table('guestbooks')->where('id', $id)->delete();

    if (request()->ajax() || request()->expectsJson()) {
        return response()->json(['success' => true]);
    }
    return back()->with('success', 'Ucapan tamu berhasil dihapus.');
}
}