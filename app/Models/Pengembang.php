<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembang extends Model
{
    use HasFactory;

    protected $table = 'pengembangs';

    protected $fillable = [
        'nama',
        'peran',
        'kelas_jurusan',
        'nis',
        'email',
        'no_hp',
        'instagram',
        'github',
        'bio',
        'motto',
        'foto',
        'urutan',
    ];
}
