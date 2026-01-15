<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Antrian;
use Carbon\Carbon;

class StoreAntrianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'user';
    }

    public function rules(): array
    {
        return [
            'dokter_id' => 'required|exists:dokters,id',
            'tanggal_kunjungan' => 'required|date|after_or_equal:today',
            'keluhan' => 'required|string|min:10',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->user()) {
                // Cek apakah sudah mendaftar ke dokter yang sama di tanggal yang sama
                $existing = Antrian::where('user_id', $this->user()->id)
                    ->where('dokter_id', $this->dokter_id)
                    ->whereDate('tanggal_kunjungan', $this->tanggal_kunjungan)
                    ->exists();

                if ($existing) {
                    $validator->errors()->add('dokter_id', 'Anda sudah mendaftar ke dokter ini pada tanggal yang sama.');
                }

                // Cek kuota 20 pasien per dokter per hari
                $count = Antrian::where('dokter_id', $this->dokter_id)
                    ->whereDate('tanggal_kunjungan', $this->tanggal_kunjungan)
                    ->count();

                if ($count >= 20) {
                    $validator->errors()->add('dokter_id', 'Kuota dokter ini sudah penuh untuk tanggal tersebut.');
                }
            }
        });
    }
}
