<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Dokter extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'poli_id',
        'schedule_day',
        'start_time',
        'end_time'
    ];

    public function poli()
    {
        return $this->belongsTo(Poli::class);
    }

    public function antrians()
    {
        return $this->hasMany(Antrian::class);
    }
}
