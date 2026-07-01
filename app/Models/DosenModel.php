<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DosenModel extends Model
{
    protected $table = "dosen";

    protected $fillable = ['id', "prodi_id", "nrp", 'nidn', 'nama', 'email', 'jenis_kelamin', 'created_at', 'updated_at'];

    public function users(): HasOne
    {
        return $this->hasOne(User::class, "email", 'email');
    }

    public function prodi()
    {
        return $this->belongsTo(ProdiModel::class);
    }
}
