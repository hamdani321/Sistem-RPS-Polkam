<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProdiModel extends Model
{


    protected $table = "prodi";

    protected $fillable = ['id', 'nama', 'singkatan', 'jenjang', 'created_at', 'updated_at'];

    public function visi(): HasOne
    {
        return $this->hasOne(VisiModel::class, "prodi_id", 'id');
    }
    public function kaprodi(): HasOne
    {
        return $this->hasOne(DosenModel::class, 'id', 'dosen_id');
    }

    public function misi(): HasMany
    {
        return $this->hasMany(MisiModel::class, "prodi_id", "id");
    }
}
