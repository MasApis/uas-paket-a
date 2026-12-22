<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruang extends Model
{
    protected $fillable = [
        'kode',
        'nama',
    ];

    public function permintaans(): HasMany
    {
        return $this->hasMany(Permintaan::class);
    }
}
