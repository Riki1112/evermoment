<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Portfolio;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    public function show(Portfolio $portfolio)
    {
        abort_unless($portfolio->status === 'published', 404);

        $portfolio->load(['images' => fn ($query) => $query->orderBy('sort_order')]);
        $portfolio->setAttribute('cover_url', $this->mediaUrl($portfolio->cover_image));

        foreach ($portfolio->images as $image) {
            $image->setAttribute('image_url', $this->mediaUrl($image->image_path));
        }

        // Skema Tahap 1 tidak memakai pivot portfolio_package. Paket terkait mengikuti kategori.
        $relatedPackages = Package::active()
            ->where('category', $portfolio->category)
            ->orderBy('total_price')
            ->get();

        if ($relatedPackages->isEmpty()) {
            $relatedPackages = Package::active()->orderBy('total_price')->limit(2)->get();
        }

        return view('client.portfolios.show', compact('portfolio', 'relatedPackages'));
    }

    private function mediaUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    }
}
