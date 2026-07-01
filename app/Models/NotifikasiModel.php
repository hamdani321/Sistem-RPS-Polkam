<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotifikasiModel extends Model
{
    protected $table = "notifikasi";
    protected $fillable = ['id', 'users_id', 'subjek', "deskripsi", "status"];
}
