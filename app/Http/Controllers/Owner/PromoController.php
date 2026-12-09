<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::latest()->get();
        $setting = Setting::first();

        $totalPromo = $promos->count();
        $promoAktif = $promos->where('status', 'aktif')->count();
        $promoTerjadwal = $promos->filter(function ($promo) {
            return $promo->tanggal_mulai->isFuture();
        })->count();
        $promoBerakhir = $promos->filter(function ($promo) {
            return $promo->tanggal_selesai->isPast();
        })->count();

        return view('owner.promos.index', compact(
            'promos',
            'setting',
            'totalPromo',
            'promoAktif',
            'promoTerjadwal',
            'promoBerakhir'
        ));
    }

    public function create()
    {
        $setting = Setting::first();

        return view('owner.promos.create', compact('setting'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_promo' => 'required|string|max:255',
            'jenis_promo' => 'required|in:diskon,paket_menu,buy_get',
            'deskripsi' => 'nullable|string',
            'nilai_promo' => 'nullable|numeric|min:0',
            'minimal_transaksi' => 'nullable|numeric|min:0',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'ketentuan' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('promos', 'public');
        }

        Promo::create($validated);

        return redirect()->route('owner.promos.index')
            ->with('success', 'Promo berhasil ditambahkan.');
    }

    public function edit(Promo $promo)
    {
        $setting = Setting::first();

        return view('owner.promos.edit', compact('promo', 'setting'));
    }

    public function update(Request $request, Promo $promo)
    {
        $validated = $request->validate([
            'nama_promo' => 'required|string|max:255',
            'jenis_promo' => 'required|in:diskon,paket_menu,buy_get',
            'deskripsi' => 'nullable|string',
            'nilai_promo' => 'nullable|numeric|min:0',
            'minimal_transaksi' => 'nullable|numeric|min:0',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'ketentuan' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        if ($request->hasFile('gambar')) {
            if ($promo->gambar) {
                Storage::disk('public')->delete($promo->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('promos', 'public');
        } else {
            unset($validated['gambar']);
        }

        $promo->update($validated);

        return redirect()->route('owner.promos.index')
            ->with('success', 'Promo berhasil diperbarui.');
    }

    public function destroy(Promo $promo)
    {
        if ($promo->gambar) {
            Storage::disk('public')->delete($promo->gambar);
        }

        $promo->delete();

        return redirect()->route('owner.promos.index')
            ->with('success', 'Promo berhasil dihapus.');
    }
}
