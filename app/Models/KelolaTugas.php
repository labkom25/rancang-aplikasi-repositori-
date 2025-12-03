<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KelolaTugas extends Model
{
    protected $guarded = ['id'];

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen');
    }

    public function mata_kuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'id_matakuliah');
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
