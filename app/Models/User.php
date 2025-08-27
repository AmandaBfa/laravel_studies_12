<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    public function posts()
    {
        // pode existir varios posts para uma entidade
        return $this->hasMany(Post::class);
    }

    public function permissions()
    {
        return $this->hasMany(UsersPermission::class);
    }
}
