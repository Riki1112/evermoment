<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Package;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::active()->orderBy('total_price')->get();

        return view('client.packages.index', compact('packages'));
    }

    public function show(Package $package)
    {
        abort_unless($package->status === 'active', 404);

        return view('client.packages.show', compact('package'));
    }
}
