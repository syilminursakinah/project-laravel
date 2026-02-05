<?php

namespace App\Models;

use App\Models\siswa;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'jurusan',
        ];

        public function sisiwa()
        {
            return $this->hasMany(siswa::class, 'id_kelas',);
        }
}
