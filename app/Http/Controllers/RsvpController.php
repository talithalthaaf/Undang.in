<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Rsvp;
use App\Models\Guestbook;

class RsvpController extends Controller
{
      public function store(Request $request, $weddingId)
    {
        // 1. Validasi seluruh data formulir
        $data = $request->validate([
            'nama_tamu' => 'required|string|max:100',
            'status_kehadiran' => 'required|in:hadir,tidak_hadir',
            'jumlah_tamu' => 'required_if:status_kehadiran,hadir|nullable|integer|min:1|max:255',
            'ucapan' => 'required|string|max:1000',
        ]);

        // 2. Jika tidak hadir, jumlah orang menjadi 0
        if ($data['status_kehadiran'] === 'tidak_hadir') {
            $data['jumlah_tamu'] = 0;
        }

        // 3. Simpan RSVP dan Guestbook sekaligus
        DB::transaction(function () use ($data, $weddingId) {

            Rsvp::create([
                'wedding_id' => $weddingId,
                'nama_tamu' => $data['nama_tamu'],
                'status_kehadiran' => $data['status_kehadiran'],
                'jumlah_tamu' => $data['jumlah_tamu'],
            ]);

            Guestbook::create([
                'wedding_id' => $weddingId,
                'nama_tamu' => $data['nama_tamu'],
                'ucapan' => $data['ucapan'],
            ]);
        });

        // 4. Kembali ke halaman undangan
        return back()->with(
            'success',
            'Konfirmasi kehadiran dan ucapan berhasil dikirim!'
        );
    }
}
