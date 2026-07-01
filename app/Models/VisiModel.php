<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisiModel extends Model
{
    protected $table = "visi";

    protected $fillable = ['id', 'prodi_id', 'keterangan'];
}
