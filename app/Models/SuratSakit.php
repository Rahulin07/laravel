<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Doctor;
use App\Models\Poly;

class SuratSakit extends Model
{
    protected $fillable = [
        'doctor_id',
        'poli_id',
        'patient_name',
        'start_date',
        'end_date',
        'diagnosis',
    ];

    public function doctor() {
        return $this->belongsTo(Doctor::class);
    }
    public function poli() {
        return $this->belongsTo(Poly::class);
    }
}
