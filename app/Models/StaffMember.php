<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StaffMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_names',
        'position',
        'telephone',
    ];

    public function permissions(): HasMany
    {
        return $this->hasMany(Permission::class);
    }
}
