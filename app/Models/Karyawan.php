<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan';

    protected $fillable = [
        'nama',
        'email',
        'jabatan',
        'tanggal_masuk',
        'gaji',
        'alamat',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }
}
