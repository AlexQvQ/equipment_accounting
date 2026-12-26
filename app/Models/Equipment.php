<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $fillable = ['name', 'serial_number', 'category', 'status', 'purchase_date', 'price'];
    protected $table = 'equipments';
    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function currentAssignment()
    {
        return $this->hasOne(Assignment::class)->whereNull('returned_at')->latestOfMany();
    }
}
