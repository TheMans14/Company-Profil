<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    // ENUM Status sesuai database
    public const STATUS_ACTIVE    = 'active';
    public const STATUS_COMPLETED = 'completed';

    // Kategori
    public const CATEGORY_DESIGN_BUILD = 'design-build';
    public const CATEGORY_MAINTENANCE  = 'pemeliharaan';

    protected $fillable = [
        'name', 'description', 'client', 'location',
        'status', 'category', 'slug', 'image',
    ];

    // Relasi
    public function photos()
    {
        return $this->hasMany(\App\Models\ProjectPhoto::class);
    }

    // Label untuk tampilan admin
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE    => 'In Progress',
            self::STATUS_COMPLETED => 'Completed',
            default                => ucfirst($this->status ?? '-'),
        };
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            self::CATEGORY_DESIGN_BUILD => 'Perancangan & Pembangunan',
            self::CATEGORY_MAINTENANCE  => 'Pemeliharaan',
            default                     => ucfirst($this->category ?? '-'),
        };
    }

    // Normalisasi input agar sesuai enum DB
    public function setStatusAttribute($value): void
    {
        $v = is_string($value) ? strtolower(trim($value)) : $value;

        $map = [
            'active'    => self::STATUS_ACTIVE,
            'completed' => self::STATUS_COMPLETED,
            'done'      => self::STATUS_COMPLETED,
            'complete'  => self::STATUS_COMPLETED,
            '2'         => self::STATUS_COMPLETED,
            '1'         => self::STATUS_ACTIVE,
        ];

        $this->attributes['status'] = $map[$v] ?? self::STATUS_ACTIVE;
    }

    public function setCategoryAttribute($value): void
    {
        $v = is_string($value) ? strtolower(trim($value)) : $value;

        $map = [
            'design-build'                => self::CATEGORY_DESIGN_BUILD,
            'perancangan & pembangunan'   => self::CATEGORY_DESIGN_BUILD,
            'perancangan dan pembangunan' => self::CATEGORY_DESIGN_BUILD,
            'pemeliharaan'                => self::CATEGORY_MAINTENANCE,
            'maintenance'                 => self::CATEGORY_MAINTENANCE,
        ];

        $this->attributes['category'] = $map[$v] ?? self::CATEGORY_DESIGN_BUILD;
    }

    // Scope proyek aktif (disesuaikan)
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }
}
