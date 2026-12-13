<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use Illuminate\Http\Request;

class BahanBakuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bahanBakus = BahanBaku::latest()->get();

        return view('admin.bahanbaku.index', compact('bahanBakus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bahanBakus = BahanBaku::query()
            ->orderBy('name')
            ->get(['name']);

        return view('admin.bahanbaku.create', compact('bahanBakus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'category'       => ['nullable', 'string', 'max:255'],
            'supplier'       => ['nullable', 'string', 'max:255'],
            'unit'           => ['required', 'string', 'max:30'],
            'current_stock'  => ['required', 'numeric', 'min:0'],
            'minimum_stock'  => ['required', 'numeric', 'min:0'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
        ]);

        // Cek apakah nama bahan baku sudah ada (tidak peduli huruf besar/kecil)
        $existing = BahanBaku::whereRaw('LOWER(name) = ?', [strtolower(trim($request->name))])->first();

        if ($existing) {
            // Konversi stok baru ke satuan yang dipakai data lama agar akurat
            $addedStock = $this->convertUnit(
                (float) $request->current_stock,
                strtolower($request->unit),
                strtolower($existing->unit)
            );

            $existing->update([
                'current_stock'  => $existing->current_stock + $addedStock,
                'purchase_price' => $request->purchase_price, // Update ke harga beli terbaru
                'supplier'       => $request->supplier ?? $existing->supplier,
            ]);

            return redirect()->route('admin.bahanbaku.index')
                ->with('success', "Stok {$existing->name} berhasil ditambahkan (+{$addedStock} {$existing->unit}).");
        }

        // Jika belum ada, buat baris bahan baku baru
        BahanBaku::create($request->all());

        return redirect()->route('admin.bahanbaku.index')
            ->with('success', 'Bahan baku baru berhasil ditambahkan.');
    }

    /**
     * Helper konversi otomatis antar satuan (kg <-> gram, liter <-> ml)
     */
    private function convertUnit(float $amount, string $fromUnit, string $toUnit): float
    {
        if ($fromUnit === $toUnit) {
            return $amount;
        }

        if ($fromUnit === 'kg' && $toUnit === 'gram') return $amount * 1000;
        if ($fromUnit === 'gram' && $toUnit === 'kg') return $amount / 1000;
        if ($fromUnit === 'liter' && $toUnit === 'ml') return $amount * 1000;
        if ($fromUnit === 'ml' && $toUnit === 'liter') return $amount / 1000;

        return $amount;
    }

    /**
     * Display the specified resource.
     */
    public function show(BahanBaku $bahanBaku)
    {
        return redirect()->route('admin.bahanbaku.edit', $bahanBaku);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BahanBaku $bahanBaku)
    {
        return view('admin.bahanbaku.edit', compact('bahanBaku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BahanBaku $bahanBaku)
    {
        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'category'       => ['nullable', 'string', 'max:255'],
            'supplier'       => ['nullable', 'string', 'max:255'],
            'unit'          => ['required', 'in:gram,kg,ml,liter,pcs,pack,botol'],
            'current_stock'  => ['required', 'numeric', 'min:0'],
            'minimum_stock'  => ['required', 'numeric', 'min:0'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
        ]);

        $bahanBaku->update($validated);

        return redirect()->route('admin.bahanbaku.index')->with('success', 'Data bahan baku berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BahanBaku $bahanBaku)
    {
        $bahanBaku->delete();

        return back()->with('success', 'Bahan baku berhasil dihapus.');
    }
}