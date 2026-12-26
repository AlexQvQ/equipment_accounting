<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = ['equipment_id', 'employee_id', 'issued_at', 'returned_at', 'note'];

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function isActive(): bool
    {
        return $this->returned_at === null;
    }
}
