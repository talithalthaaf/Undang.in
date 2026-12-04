<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Data Mempelai & Acara (placeholder utk disambung ke tabel weddings)
        $wedding = (object) [
            'couple_name' => 'Hery & Dhika',
            'event_date'  => 'Sabtu, 22 Agustus 2026',
        ];

        // Data Statistik & Rasio Kehadiran
        $stats = [
            'total_konfirmasi' => 48,
            'tamu_hadir'       => 36,
            'total_pax_hadir'  => 112,
            'persen_hadir'     => 75,
            'berhalangan'      => 12,
            'persen_absen'     => 25,
            'total_ucapan'     => 41,
            'total_tanggapan'  => 142,
            'total_pesan'      => 89,
        ];

        // Live Stream RSVP (5 Terbaru)
        $recentRsvps = [
            (object) ['initial' => 'B', 'name' => 'Baskara Mahendra', 'relation' => 'Sahabat Kuliah', 'status' => 'hadir', 'pax' => '2 Orang'],
            (object) ['initial' => 'D', 'name' => 'dr. Dian Sastrowardoyo', 'relation' => 'Keluarga Besar Groom', 'status' => 'hadir', 'pax' => '3 Orang'],
            (object) ['initial' => 'A', 'name' => 'Andra Ramadhan', 'relation' => 'Rekan Kerja Kantor', 'status' => 'berhalangan', 'pax' => '-'],
            (object) ['initial' => 'T', 'name' => 'Tara Basro & Daniel', 'relation' => 'VIP Guest', 'status' => 'hadir', 'pax' => '2 Orang'],
            (object) ['initial' => 'R', 'name' => 'Reza Rahadian', 'relation' => 'Teman Komunitas Seni', 'status' => 'hadir', 'pax' => '1 Orang'],
        ];

        // Buku Tamu Digital (Ucapan & Foto Terbaru)
        $recentWishes = [
            (object) [
                'id'        => 1,
                'initials'  => 'CL',
                'sender'    => 'Chelsea & Glenn',
                'time_ago'  => '12 menit yang lalu',
                'message'   => 'Selamat menempuh babak baru Hery & Dhika tercinta! Semoga cinta kalian terus mekar seindah bunga musim semi. Sampai jumpa di hari H! 🌸✨',
                'photo_url' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=200&q=80',
                'is_pinned' => true,
            ],
            (object) [
                'id'        => 2,
                'initials'  => 'IA',
                'sender'    => 'Iko Uwais & Audy',
                'time_ago'  => '45 menit yang lalu',
                'message'   => 'Barakallahu lakum wa baraka alaikum! Lancar seluruh persiapannya ya Hery & Dhika. Kami pasti hadir berdua! 🌿🥂',
                'photo_url' => null,
                'is_pinned' => false,
            ],
        ];

        return view('dashboard', compact('user', 'wedding', 'stats', 'recentRsvps', 'recentWishes'));
    }

    public function togglePin($id)
    {
        return back()->with('success', 'Status sematkan ucapan diperbarui.');
    }

    public function destroyWish($id)
    {
        return back()->with('success', 'Ucapan berhasil dihapus.');
    }
}