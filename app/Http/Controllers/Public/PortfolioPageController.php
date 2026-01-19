<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PortfolioPageController extends Controller
{
    /**
     * Menu publik yang ditampilkan (2 kategori saja).
     * - key   : slug query (?category=...)
     * - name  : nama kategori sesuai kolom `name` pada DB (untuk validasi)
     * - label : teks tombol yang ditampilkan di UI
     */
    private array $menu = [
        'design-build' => [
            'name'  => 'Perancangan & Pembangunan',   // nama di DB
            'label' => 'Landscape Construction',      // label di UI
        ],
        'maintenance'  => [
            'name'  => 'Pemeliharaan',                // nama di DB
            'label' => 'Landscape Maintenance',       // label di UI
        ],
    ];

    /**
     * Aliases/legacy agar link lama tetap jalan.
     * apapun di kanan akan dipetakan ke slug yang dipakai di kiri.
     */
    private array $aliases = [
        // label Indonesia lama
        'perancangan-pembangunan' => 'design-build',
        'perancangan-dan-pembangunan' => 'design-build',
        'pemeliharaan' => 'maintenance',

        // label Inggris baru
        'landscape-construction' => 'design-build',
        'landscape-maintenance'  => 'maintenance',
    ];

    /**
     * GET /portfolio
     */
    public function index(Request $request)
    {
        // Ambil parameter kategori (bisa slug / bisa label) lalu normalisasi ke slug valid
        $raw     = trim((string) $request->query('category', ''));
        $slug    = $this->normalizeToSlug($raw);
        $active  = null;

        // Ambil list kategori dari DB utk ditampilkan (kecuali yang dihapus: softscape*)
        $categories = PortfolioCategory::query()
            ->whereNotIn('slug', ['softscape', 'softscape-hardscape'])
            ->orderBy('name')
            ->get();

        // Query portofolio + relasi yang dibutuhkan
        $query = Portfolio::query()
            ->with(['categories', 'photos']);

        // Filter jika slug valid & termasuk menu publik
        if ($slug && isset($this->menu[$slug])) {
            $active = $slug;
            $query->whereHas('categories', function ($q) use ($slug) {
                $q->where('slug', $slug);
            });
        }

        $portfolios = $query
            ->latest()
            ->paginate(9)
            ->withQueryString(); // agar query ?category tetap nempel saat paging

        return view('public.portfolio.index', [
            'portfolios' => $portfolios,
            'categories' => $categories, // kalau blade kamu masih butuh list kategori DB
            'menu'       => $this->menu, // tombol-tombol filter 2 kategori
            'active'     => $active,     // menandai yang aktif
        ]);
    }

    /**
     * GET /portfolio/{slug}
     */
    public function show(string $slug)
    {
        $portfolio = Portfolio::with(['categories', 'photos'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.portfolio.show', compact('portfolio'));
    }

    /**
     * Normalisasi beragam input (?category=...) menjadi slug yang valid.
     * Menerima:
     *  - slug langsung: design-build / maintenance
     *  - label lama: "Perancangan & Pembangunan" / "Pemeliharaan"
     *  - label baru: "Landscape Construction" / "Landscape Maintenance"
     */
    private function normalizeToSlug(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        // Kalau sudah salah satu slug valid -> pakai langsung
        $lower = Str::of($value)->lower()->toString();
        if (isset($this->menu[$lower])) {
            return $lower;
        }

        // Ubah ke bentuk slug dasar
        $slug = Str::slug($value);

        // Cek alias/legacy
        if (isset($this->aliases[$slug])) {
            return $this->aliases[$slug];
        }

        // Terakhir: coba cocokkan dengan nama kategori dari menu (kolom name di DB)
        foreach ($this->menu as $key => $meta) {
            if (Str::lower($meta['name']) === Str::lower($value)) {
                return $key;
            }
        }

        return null; // tidak dikenali
    }
}
