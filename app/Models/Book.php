<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'stok',
        'cover',
    ];

    protected $appends = ['cover_url'];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function getCoverUrlAttribute()
    {
        return $this->cover
            ? url('/api/books/' . $this->id . '/cover')
            : null;
    }
}