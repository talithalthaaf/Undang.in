<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wedding;
use App\Models\Guestbook;

class InvitationController extends Controller
{
    public function show($slug)
    {
        // 1. Ambil data pernikahan berdasarkan slug
        $wedding = Wedding::where('slug', $slug)->first();

        // 2. Jika undangan tidak ditemukan, tampilkan 404
        if (!$wedding) {
            abort(404, 'Undangan tidak ditemukan');
        }

        // 3. Ambil data ucapan tamu berdasarkan ID pernikahan
        $guestbooks = Guestbook::where('wedding_id', $wedding->id)
            ->latest()
            ->get();

        // Gunakan dua nama variabel agar kompatibel dengan kedua template
        $ucapanTamu = $guestbooks;

        // 4. Tampilkan template sesuai pilihan pengantin
        if ($wedding->template == 'whimsical') {
            return view('invitation.whimsical', compact('wedding', 'guestbooks', 'ucapanTamu'));
        }

        return view('invitation.minimalist', compact('wedding', 'guestbooks', 'ucapanTamu'));
    }
}
