<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'stu_first_name',
        'stu_last_name',
        'gender',
        'trade',
        'class_name',
        'level',
    ];

    public function permissions(): HasMany
    {
        return $this->hasMany(Permission::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->stu_first_name . ' ' . $this->stu_last_name);
    }
}
