<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use App\Models\PortfolioPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    private array $hiddenCategorySlugs = ['softscape', 'softscape-hardscape'];
    public function index()
    {
        $portfolios = Portfolio::with('categories')->latest('id')->paginate(15);

        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create()
    {
        $categories = PortfolioCategory::whereNotIn('slug', $this->hiddenCategorySlugs)
            ->orderBy('name')
            ->get();

        return view('admin.portfolios.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $allowedCategoryIds = PortfolioCategory::whereNotIn('slug', $this->hiddenCategorySlugs)->pluck('id')->all();

        $data = $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'description'           => ['nullable', 'string'],
            'client'                => ['nullable', 'string', 'max:255'],
            'location'              => ['nullable', 'string', 'max:255'],
            'image'                 => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'categories'            => ['nullable', 'array'],
            'categories.*'          => ['integer', Rule::in($allowedCategoryIds)],
            'photos'                => ['nullable', 'array'],
            'photos.*'              => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $portfolio = Portfolio::create($data);

        if ($request->hasFile('image')) {
            $portfolio->image = $request->file('image')->store('portfolios', 'public');
            $portfolio->save();
        }

        // sync kategori (hanya yang diizinkan)
        $portfolio->categories()->sync($request->input('categories', []));

        // simpan foto tambahan bila ada
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $f) {
                $path = $f->store('portfolio_photos', 'public');
                $portfolio->photos()->create(['path' => $path]);
            }
        }

        return redirect()->route('admin.portfolios.index')->with('success', 'Portofolio berhasil dibuat.');
    }

    public function edit(Portfolio $portfolio)
    {
        $portfolio->load(['categories', 'photos']);

        $categories = PortfolioCategory::whereNotIn('slug', $this->hiddenCategorySlugs)
            ->orderBy('name')
            ->get();

        return view('admin.portfolios.edit', compact('portfolio', 'categories'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $allowedCategoryIds = PortfolioCategory::whereNotIn('slug', $this->hiddenCategorySlugs)->pluck('id')->all();

        $data = $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'description'           => ['nullable', 'string'],
            'client'                => ['nullable', 'string', 'max:255'],
            'location'              => ['nullable', 'string', 'max:255'],
            'image'                 => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'categories'            => ['nullable', 'array'],
            'categories.*'          => ['integer', Rule::in($allowedCategoryIds)],
            'photos'                => ['nullable', 'array'],
            'photos.*'              => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $portfolio->update($data);

        if ($request->hasFile('image')) {
            if ($portfolio->image && Storage::disk('public')->exists($portfolio->image)) {
                Storage::disk('public')->delete($portfolio->image);
            }
            $portfolio->image = $request->file('image')->store('portfolios', 'public');
            $portfolio->save();
        }

        // sync kategori (hanya yang diizinkan)
        $portfolio->categories()->sync($request->input('categories', []));

        // tambah foto baru bila diupload
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $f) {
                $path = $f->store('portfolio_photos', 'public');
                $portfolio->photos()->create(['path' => $path]);
            }
        }

        return redirect()->route('admin.portfolios.index')->with('success', 'Portofolio berhasil diperbarui.');
    }


    // opsional: hapus foto galeri
    public function destroyPhoto(Portfolio $portfolio, PortfolioPhoto $photo)
    {
        abort_unless($photo->portfolio_id === $portfolio->id, 404);

        if ($photo->image && Storage::exists($photo->image)) {
            Storage::delete($photo->image);
        }
        $photo->delete();

        return back()->with('success', 'Foto dihapus.');
    }

    public function destroy(Portfolio $portfolio)
    {
        $portfolio->delete();

        return back()->with('success', 'Portofolio dihapus.');
    }
}
