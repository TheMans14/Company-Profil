<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'client',
        'location',
        'description',
        'image',
        'started_at',
        'finished_at',
    ];

    /**
     * Foto-foto portofolio.
     */
    public function photos()
    {
        // Sesuaikan nama model foto kamu kalau beda
        return $this->hasMany(PortfolioPhoto::class);
    }

    /**
     * Kategori portofolio (many-to-many).
     * PENTING: gunakan pivot yang benar sesuai DB dump kamu:
     *   - table: portfolio_portfolio_category
     *   - FK   : portfolio_id, portfolio_category_id
     */
    public function categories()
    {
        return $this->belongsToMany(
            PortfolioCategory::class,
            'portfolio_portfolio_category',  // ✅ pivot yang benar
            'portfolio_id',
            'portfolio_category_id'
        )->withTimestamps();
    }
}
