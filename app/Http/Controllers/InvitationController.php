<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wedding;
use App\Models\Guestbook;

class InvitationController extends Controller
{
    public function show($slug)
    {
        // 1. Ambil data pernikahan dari database berdasarkan slug
        $wedding = Wedding::where('slug', $slug)->first();

        // 2. Jika undangan tidak ditemukan, tampilkan 404
        if (!$wedding) {
            abort(404, 'Undangan tidak ditemukan');
        }

        // 3. Ambil data ucapan dari database berdasarkan ID pernikahan
        // (latest() artinya urutkan dari yang paling baru)
        $ucapanTamu = Guestbook::where('wedding_id', $wedding->id)->latest()->get();

        // 4. Pilih template berdasarkan pilihan pengantin di form
        if ($wedding->template == 'whimsical') {
            return view('invitation.whimsical', compact('wedding', 'ucapanTamu'));
        } else {
            return view('invitation.minimalist', compact('wedding', 'ucapanTamu'));
        }
    }
}