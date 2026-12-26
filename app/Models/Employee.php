<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = ['full_name', 'position', 'department', 'email'];

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
}
