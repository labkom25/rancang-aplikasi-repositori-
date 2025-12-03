<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    //
    protected $guarded = ['id'];

    public function KelolaTugas()
    {
        return $this->hasMany(KelolaTugas::class, 'id_dosen');
    }
}
