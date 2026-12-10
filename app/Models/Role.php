<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['slug', 'name'];

    // Связь: роль имеет много пользователей
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
