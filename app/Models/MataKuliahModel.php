<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MataKuliahModel extends Model
{
    protected $table = "mata_kuliah";

    protected $fillable = ['id', 'prodi_id', 'dosen_id', 'semester', 'semester_id', "nama", "kode", "sks_teori", 'sks_praktek', "sifat", 'created_at', 'updated_at'];
    public function semester(): HasOne
    {
        return $this->hasOne(SemesterModel::class, "id", "semester_id");
    }

    public function repositories(): HasMany
    {
        return $this->hasMany(RepositoryModel::class, "mata_kuliah_id", "id");
    }

    public function dosen(): HasOne
    {
        return $this->hasOne(DosenModel::class, "id", "dosen_id");
    }
}
