<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class UsersRoleModel extends Model
{
    protected $table = "users_role";

    protected $fillable = ['id', 'user_id', 'role_id'];

    public function role(): HasOne
    {
        return $this->hasOne(RoleModel::class, 'id', 'role_id');
    }
}
