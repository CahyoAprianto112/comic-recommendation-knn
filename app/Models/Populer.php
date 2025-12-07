<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Populer extends Model
{
    protected $table = 'populer';
    protected $fillable = [
        'komik_id',
        'title',
        'rating',
        'jenis',
        'genre',
        'chapter',
        'img'
    ];

    public function komik(): BelongsTo
    {
        return $this->belongsTo(Komik::class, 'komik_id');
    }
}