<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komik extends Model
{
    use HasFactory;
    protected $table = 'komik';

    // Nentuin field apa aja yang boleh diisi
    protected $fillable = [
        'title',
        'author',
        'artist',
        'rating',
        'jenis',
        'penanda_buku',
        'genre',
        'peringkat',
        'chapter',
        'pengunjung',
        'img',
        'url',
        'sinopsis',
        'slug'
    ];

    // Ubah tipe data (kayak JSON ↔️ array)
    protected $casts = [
        'author' => 'array',
        'artist' => 'array',
        'genre' => 'array',
    ];

    // Ngilangin field dari response/output JSON
    protected $hidden = [
        'created_at',
        'updated_at',
    ];


    public function rekomendasi()
    {
        return $this->hasMany(Rekomendasi::class, 'komik_id');
    }

    public function populer()
    {
        return $this->hasMany(Populer::class, 'komik_id');
    }


    // Bookmark
    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    public function bookmarkedByUsers()
    {
        return $this->belongsToMany(User::class, 'bookmarks')->withTimestamps();
    }

    // Helper method untuk menghitung jumlah bookmark
    public function bookmarkCount()
    {
        return $this->bookmarks()->count();
    }
}