<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RepositoryModel extends Model
{
    protected $table = "repositories";

    protected $fillable = ['id', 'mata_kuliah_id', 'prodi_id', 'path', 'kategori', 'created_at', 'updated_at'];

    public function mata_kuliah(): HasOne
    {
        return $this->hasOne(MataKuliahModel::class, "id", "mata_kuliah_id");
    }
}
