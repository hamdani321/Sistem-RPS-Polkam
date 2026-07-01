<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MisiModel extends Model
{
    protected $table = "misi";
    protected $fillable = ['id', 'prodi_id', 'keterangan'];
}
