<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poly extends Model
{
    protected $fillable = [
        'poli',
    ];

    public function suratSakits() {
        return $this->hasMany(SuratSakit::class);
    }

}
