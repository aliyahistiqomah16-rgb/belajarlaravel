<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa1 extends Model
{
    protected $table = 'siswa1';

    protected $fillable = [
        'nis',
        'umur',
        'nama',
        'alamat',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'no_telp',
    ];
    //
}
