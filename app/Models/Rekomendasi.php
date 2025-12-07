<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rekomendasi extends Model
{
    use HasFactory;
    protected $table = 'rekomendasi';
    protected $fillable = [
        'komik_id',
        'title',
        'rating',
        'jenis',
        'genre',
        'chapter',
        'img'
    ];
    public function komik()
    {
        return $this->belongsTo(Komik::class, 'komik_id');
    }

}