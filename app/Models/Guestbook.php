<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guestbook extends Model
{
    protected $fillable = [
       'wedding_id',
        'nama_tamu',
        'ucapan',
        'is_pinned', 
    ];

    public function wedding()
    {
        return $this->belongsTo(Wedding::class);
    }
}
