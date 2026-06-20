<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';

    protected $fillable = [
        'nim',
        'nama',
        'jurusan',
        'angkatan',
        'alamat',
        'email',
        'no_hp',
    ];

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }

    public function krs()
    {
        return $this->hasMany(Krs::class);
    }

    public function user()
    {
        return $this->hasOne(User::class, 'email', 'email');
    }
}
