<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    /**
     * ✅ Relasi Many-to-Many dengan Permission
     */
    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    /**
     * Scope untuk role aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}