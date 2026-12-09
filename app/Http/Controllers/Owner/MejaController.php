<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Meja;
use App\Models\Setting;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
class MejaController extends Controller
{
    // Menampilkan halaman info meja
   
public function index()
{
    $mejas = Meja::orderBy('kode_meja')->get();

   

    $totalMeja = $mejas->count();
    $mejaKosong = $mejas->where('status', 'Kosong')->count();
    $mejaTerisi = $mejas->where('status', 'Terisi')->count();
    $perluDibersihkan = $mejas->where('status', 'Perlu Dibersihkan')->count();

    $setting = Setting::first();

    return view('owner.mejas.index', compact(
        'mejas',
        'totalMeja',
        'mejaKosong',
        'mejaTerisi',
        'perluDibersihkan',
        'setting'
    ));
}


    // Menampilkan form tambah meja
    public function create()
    {
        $setting = Setting::first();

        return view('owner.mejas.create', compact('setting'));
    }

    // Menyimpan meja baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_meja' => 'required|string|max:255|unique:mejas,kode_meja',
            'area' => 'required|string|max:100',
            'lantai' => 'required|integer|min:1',
            'jenis_area' => 'required|in:Indoor,Outdoor',
            'kapasitas' => 'required|integer|min:1',
            'status' => 'required|in:Kosong,Terisi,Perlu Dibersihkan',
        ]);

        Meja::create($validated);

        return redirect()->route('owner.mejas.index')
            ->with('success', 'Meja berhasil ditambahkan.');
    }

    // Menampilkan form edit meja
    public function edit(Meja $meja)
    {
        $setting = Setting::first();

        return view('owner.mejas.edit', compact('meja', 'setting'));
    }

    // Memperbarui meja
    public function update(Request $request, Meja $meja)
    {
        $validated = $request->validate([
            'kode_meja' => 'required|string|max:255|unique:mejas,kode_meja,' . $meja->id,
            'area' => 'required|string|max:100',
            'lantai' => 'required|integer|min:1',
            'jenis_area' => 'required|in:Indoor,Outdoor',
            'kapasitas' => 'required|integer|min:1',
            'status' => 'required|in:Kosong,Terisi,Perlu Dibersihkan',
        ]);

        $meja->update($validated);

        return redirect()->route('owner.mejas.index')
            ->with('success', 'Meja berhasil diperbarui.');
    }
public function qr(Meja $meja)
{
    $url = route('customer.home', [
        'token' => $meja->qr_token
    ]);

    $qr = QrCode::format('svg')
        ->size(400)
        ->margin(2)
        ->generate($url);

    return response($qr)
        ->header('Content-Type', 'image/svg+xml');
}
    // Menghapus meja
    public function destroy(Meja $meja)
    {
        $meja->delete();

        return redirect()->route('owner.mejas.index')
            ->with('success', 'Meja berhasil dihapus.');
    }
}
