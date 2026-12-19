<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OwnerPackageController extends Controller
{
    /**
     * Daftar seluruh paket.
     */
    public function index(Request $request)
    {
        $query = Package::query();

        // Pencarian nama paket
        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('badge', 'like', "%{$search}%");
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
            'active', 'inactive'
        ], true)) {
            $query->where('status', $request->query('status'));
        }

        $packages = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('owner.packages.index', [
            'packages' => $packages,
            'totalCount' => Package::count(),
            'activeCount' => Package::where('status', 'active')->count(),
            'inactiveCount' => Package::where('status', 'inactive')->count(),
        ]);
    }

    /**
     * Form tambah paket.
     */
    public function create()
    {
        return view('owner.packages.form', [
            'package' => new Package(),
        ]);
    }

    /**
     * Simpan paket baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        Package::create($this->prepareData($validated));

        return redirect()
            ->route('owner.packages.index')
            ->with('success', 'Paket fotografi berhasil ditambahkan.');
    }

    /**
     * Form edit paket.
     */
    public function edit(Package $package)
    {
        return view('owner.packages.form', compact('package'));
    }

    /**
     * Perbarui paket.
     */
    public function update(Request $request, Package $package)
    {
        $validated = $request->validate($this->rules());

        $package->update($this->prepareData($validated));

        return redirect()
            ->route('owner.packages.index')
            ->with('success', 'Paket fotografi berhasil diperbarui.');
    }

    /**
     * Hapus paket jika belum digunakan dalam booking.
     */
    public function destroy(Package $package)
    {
        $hasBookings = DB::table('bookings')
            ->where('package_id', $package->id)
            ->exists();

        if ($hasBookings) {
            return redirect()
                ->route('owner.packages.index')
                ->with(
                    'error',
                    'Paket sudah memiliki riwayat pemesanan. Gunakan status Nonaktif agar riwayat booking tetap aman.'
                );
        }

        $package->delete();

        return redirect()
            ->route('owner.packages.index')
            ->with('success', 'Paket fotografi berhasil dihapus.');
    }

    /**
     * Aturan validasi.
     */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'category' => [
                'required',
                'in:prewedding,wedding,portrait'
            ],

            'badge' => ['nullable', 'string', 'max:255'],

            'total_price' => [
                'required',
                'integer',
                'min:1'
            ],

            'duration_minutes' => [
                'required',
                'integer',
                'min:1'
            ],

            'crew_count' => [
                'required',
                'integer',
                'min:1',
                'max:255'
            ],

            'turnaround_days' => [
                'required',
                'integer',
                'min:1',
                'max:65535'
            ],

            'inclusions_text' => [
                'nullable',
                'string',
                'max:10000'
            ],

            'status' => [
                'required',
                'in:active,inactive'
            ],
        ];
    }

    /**
     * Ubah fasilitas dari textarea menjadi array JSON.
     */
    private function prepareData(array $validated): array
    {
        $lines = preg_split(
            '/\r\n|\r|\n/',
            $validated['inclusions_text'] ?? ''
        );

        $validated['inclusions'] = array_values(
            array_filter(
                array_map('trim', $lines ?: []),
                fn ($line) => $line !== ''
            )
        );

        unset($validated['inclusions_text']);

        return $validated;
    }
}
