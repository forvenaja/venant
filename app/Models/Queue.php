<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;   // BARIS INI YANG HILANG!!

class Queue extends Model
{
    use HasFactory;   // sekarang sudah bisa dipakai

    protected $fillable = [
    'nomor_antrian',
    'nama',
    'keperluan',
    'status',
    'waktu_daftar',
    'waktu_dipanggil',
];

    protected $casts = [
        'waktu_dipanggil' => 'datetime',
    ];
}