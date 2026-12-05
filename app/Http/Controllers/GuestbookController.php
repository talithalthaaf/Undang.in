<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guestbook;

class GuestbookController extends Controller
{
     public function store(Request $request, $weddingId)
    {
        // Memeriksa data ucapan dan foto
        $data = $request->validate([
            'nama_tamu' => 'required|string|max:100',
            'ucapan' => 'required|string|max:1000',
        ]);


        // Menyimpan data guestbook
        Guestbook::create([
            'wedding_id' => $weddingId,
            'nama_tamu' => $data['nama_tamu'],
            'ucapan' => $data['ucapan'],
            
        ]);

        return back()->with('success', 'Ucapan berhasil dikirim!');
    }
}
