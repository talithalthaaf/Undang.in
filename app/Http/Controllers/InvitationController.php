<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InvitationController extends Controller
{
    public function show($slug)
    {
        // data dummy sementara 
        $wedding = (object) [
            'bride_nickname' => 'Alya',
            'groom_nickname' => 'Rizky',
            'wedding_date' => '20 Juni 2027',
            'location_name' => 'Plataran Menteng Garden Conservatory',
            'maps_link' => 'https://maps.google.com/?q=Plataran+Menteng+Jakarta',
            'template' => 'minimalist' 
        ];

        // pemilihan template 
        if ($wedding->template == 'whimsical') {
            return view('invitation.whimsical', compact('wedding'));
        } else {
            return view('invitation.minimalist', compact('wedding'));
        }
    }
}