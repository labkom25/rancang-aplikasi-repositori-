<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $guarded = ['id'];

    public function kelolaTugas()
    {
        return $this->hasMany(KelolaTugas::class, 'id_matakuliah');
    }
}
