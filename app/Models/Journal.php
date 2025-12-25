<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Journal extends Model
{
    protected $fillable = [
        'uuid',
        'judul',
        'abstrak',
        'penulis',
        'tanggal',
    ];

    // otomatis generate UUID
    protected static function booted()
    {
        static::creating(function ($journal) {
            $journal->uuid = (string) Str::uuid();
        });
    }
}
