<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function index()
    {
        $about = About::first();
        return view('admin.about.index', compact('about'));
    }

    public function edit()
    {
        // asumsi satu baris about
        $about = About::firstOrFail();
        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request)
    {
        $about = About::firstOrFail();

        // validasi field lama kamu + excel (opsional)
        $validated = $request->validate([
            // contoh: sesuaikan dengan field yang sudah ada
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|max:4096',

            // file excel (opsional)
            'profil_excel' => 'nullable|file|mimes:xlsx,xls|max:10240', // 10MB
        ]);

        // update field lama (optional, sesuaikan)
        $about->fill([
            'title'       => $validated['title']       ?? $about->title,
            'description' => $validated['description'] ?? $about->description,
        ]);

        // handle upload image lama kalau ada (opsional – hanya jika memang ada field image)
        if ($request->hasFile('image')) {
            if ($about->image) {
                Storage::disk('public')->delete($about->image);
            }
            $about->image = $request->file('image')->store('about', 'public');
        }

        // === upload excel (bagian baru) ===
        if ($request->hasFile('profil_excel')) {
            // hapus file lama bila ada
            if ($about->profil_excel) {
                Storage::disk('public')->delete($about->profil_excel);
            }
            // simpan file baru
            $path = $request->file('profil_excel')->store('downloads', 'public'); // -> storage/app/public/downloads/xxx.xlsx
            $about->profil_excel = $path;
        }

        $about->save();

        return redirect()->route('admin.about.edit')->with('success', 'Profil perusahaan diperbarui.');
    }
}
