<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wedding; 

class InvitationController extends Controller
{
    public function show($slug)
    {
        // ambil data dari database berdasarkan slug
        $wedding = Wedding::where('slug', $slug)->first();

        // jika undangan tidak ada
        if (!$wedding) {
            abort(404, 'Undangan tidak ditemukan');
        }

        // pilih template
        if ($wedding->template == 'whimsical') {
            return view('invitation.whimsical', compact('wedding'));
        } else {
            return view('invitation.minimalist', compact('wedding'));
        }
    }
}