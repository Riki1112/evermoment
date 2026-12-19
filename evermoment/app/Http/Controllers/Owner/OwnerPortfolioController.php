<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class OwnerPortfolioController extends Controller
{
    public function index(Request $request)
    {
        $query = Portfolio::query()->withCount('images');

        // Pencarian karya
        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('client_name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if (in_array($request->query('category'), [
            'prewedding', 'wedding', 'portrait'
        ], true)) {
            $query->where('category', $request->query('category'));
        }

        // Filter status
        if (in_array($request->query('status'), [
            'published', 'draft'
        ], true)) {
            $query->where('status', $request->query('status'));
        }

        $portfolios = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('owner.portfolios.index', [
            'portfolios' => $portfolios,
            'totalCount' => Portfolio::count(),
            'publishedCount' => Portfolio::where('status', 'published')->count(),
            'draftCount' => Portfolio::where('status', 'draft')->count(),
        ]);
    }

    public function create()
    {
        return view('owner.portfolios.form', [
            'portfolio' => new Portfolio(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:prewedding,wedding,portrait'],
            'client_name' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'concept' => ['nullable', 'string', 'max:5000'],
            'cover_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120'
            ],
            'status' => ['required', 'in:published,draft'],
        ]);

        $imagePath = $request->file('cover_image')
            ->store('portfolios', 'public');

        if (! $imagePath) {
            return back()
                ->withInput()
                ->withErrors([
                    'cover_image' => 'Foto gagal disimpan. Silakan coba kembali.',
                ]);
        }

        try {
            Portfolio::create([
                'title' => $validated['title'],
                'slug' => $this->uniqueSlug($validated['title']),
                'category' => $validated['category'],
                'client_name' => $validated['client_name'] ?? null,
                'location' => $validated['location'] ?? null,
                'concept' => $validated['concept'] ?? null,
                'cover_image' => $imagePath,
                'status' => $validated['status'],
                'published_at' => $validated['status'] === 'published'
                    ? now()
                    : null,
            ]);
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($imagePath);
            throw $exception;
        }

        return redirect()
            ->route('owner.portfolios.index')
            ->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function edit(Portfolio $portfolio)
    {
        return view('owner.portfolios.form', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:prewedding,wedding,portrait'],
            'client_name' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'concept' => ['nullable', 'string', 'max:5000'],
            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120'
            ],
            'status' => ['required', 'in:published,draft'],
        ]);

        $oldImagePath = $portfolio->cover_image;
        $newImagePath = null;

        if ($request->hasFile('cover_image')) {
            $newImagePath = $request->file('cover_image')
                ->store('portfolios', 'public');

            if (! $newImagePath) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'cover_image' => 'Foto baru gagal disimpan.',
                    ]);
            }
        }

        $slug = $portfolio->title === $validated['title']
            ? $portfolio->slug
            : $this->uniqueSlug($validated['title'], $portfolio->id);

        $data = [
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'client_name' => $validated['client_name'] ?? null,
            'location' => $validated['location'] ?? null,
            'concept' => $validated['concept'] ?? null,
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published'
                ? ($portfolio->published_at ?? now())
                : null,
        ];

        if ($newImagePath) {
            $data['cover_image'] = $newImagePath;
        }

        try {
            $portfolio->update($data);
        } catch (Throwable $exception) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $exception;
        }

        // Hapus foto lama setelah perubahan database berhasil.
        if ($newImagePath && $oldImagePath && ! $this->isExternalUrl($oldImagePath)) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()
            ->route('owner.portfolios.index')
            ->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio)
    {
        $imagePaths = $portfolio->images()
            ->pluck('image_path')
            ->push($portfolio->cover_image)
            ->filter(fn ($path) => $path && ! $this->isExternalUrl($path))
            ->unique()
            ->values()
            ->all();

        $portfolio->delete();

        if (! empty($imagePaths)) {
            Storage::disk('public')->delete($imagePaths);
        }

        return redirect()
            ->route('owner.portfolios.index')
            ->with('success', 'Portofolio berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);

        if ($baseSlug === '') {
            $baseSlug = 'portofolio';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Portfolio::query()
                ->where('slug', $slug)
                ->when(
                    $ignoreId !== null,
                    fn ($query) => $query->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function isExternalUrl(string $path): bool
    {
        return Str::startsWith($path, ['http://', 'https://']);
    }
}
