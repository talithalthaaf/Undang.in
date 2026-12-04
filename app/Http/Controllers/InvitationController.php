<?php

namespace App\Http\Controllers;

use App\Models\Wedding;
use App\Models\Guestbook;

class InvitationController extends Controller
{
    public function show($slug)
    {
        $wedding = Wedding::where('slug', $slug)->first();

        if (!$wedding) {
            abort(404, 'Undangan tidak ditemukan');
        }

        $guestbooks = Guestbook::where('wedding_id', $wedding->id)
            ->latest()
            ->get();

        if ($wedding->template == 'whimsical') {
            return view('invitation.whimsical', compact('wedding', 'guestbooks'));
        }

        return view('invitation.minimalist', compact('wedding', 'guestbooks'));
    }
}