<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortfolioCategory extends Model
{
    use HasFactory;

    protected $table = 'portfolio_categories';

    protected $fillable = [
        'name',
        'slug',
    ];

    /**
     * Portofolio pada kategori ini.
     */
    public function portfolios()
    {
        return $this->belongsToMany(
            Portfolio::class,
            'portfolio_portfolio_category',   // ✅ pivot yang benar
            'portfolio_category_id',
            'portfolio_id'
        )->withTimestamps();
    }
}
