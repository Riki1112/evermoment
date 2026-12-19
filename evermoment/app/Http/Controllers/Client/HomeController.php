<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = ['prewedding', 'wedding', 'portrait'];
        $category = strtolower((string) $request->query('kategori', 'semua'));
        if ($category !== 'semua' && ! in_array($category, $categories, true)) {
            $category = 'semua';
        }

        $portfolioQuery = Portfolio::published()
            ->with('images')
            ->orderByDesc('published_at');

        if ($category !== 'semua') {
            $portfolioQuery->where('category', $category);
        }

        $portfolios = $portfolioQuery->paginate(6)->withQueryString();
        $featuredPortfolio = Portfolio::published()
            ->whereNotNull('cover_image')
            ->orderByDesc('published_at')
            ->first();

        if ($featuredPortfolio) {
            $featuredPortfolio->setAttribute('cover_url', $this->mediaUrl($featuredPortfolio->cover_image));
        }

        foreach ($portfolios as $portfolio) {
            $portfolio->setAttribute('cover_url', $this->mediaUrl($portfolio->cover_image));
        }

        $packages = Package::active()->orderBy('total_price')->limit(3)->get();

        return view('client.home', compact(
            'category',
            'portfolios',
            'featuredPortfolio',
            'packages'
        ));
    }

    private function mediaUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return Str::startsWith($path, ['http://', 'https://'])
            ? $path
            : asset('storage/' . ltrim($path, '/'));
    }
}
