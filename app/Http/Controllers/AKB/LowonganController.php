<?php

namespace App\Http\Controllers\AKB;

use App\Http\Controllers\Controller;
use App\Models\InformasiLowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class LowonganController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:user');
    }

    public function index()
    {
        $lowongans = InformasiLowongan::where('admin_id', auth()->id())
            ->latest()
            ->paginate(10);
            
        return view('akb.lowongan.index', compact('lowongans'));
    }

    public function create()
    {
        return view('akb.lowongan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'perusahaan' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'posisi' => 'required|string|max:255',
            'gaji' => 'nullable|string|max:100',
            'kualifikasi' => 'required|string',
            'jenis_pekerjaan' => 'required|in:penuh_waktu,paruh_waktu,magang,kontrak,freelance',
            'batas_pendaftaran' => 'required|date|after:today',
            'link_pendaftaran' => 'required|url',
            'kontak' => 'required|string|max:255',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle file upload if poster is present
        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('lowongan-posters', 'public');
            $validated['poster'] = $path;
        }

        // Set default values for required fields
        $validated['admin_id'] = auth()->id();
        $validated['tanggal'] = now();
        $validated['deskripsi'] = $validated['kualifikasi']; // Use kualifikasi as deskripsi
        $validated['jenis_lowongan'] = 'dalam_negeri';
        $validated['status'] = 'ditutup'; // Default status for AKB-submitted lowongan

        // Create the lowongan
        InformasiLowongan::create($validated);

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil ditambahkan dan sedang menunggu persetujuan admin.');
    }

    public function edit(InformasiLowongan $lowongan)
    {
        $this->authorize('update', $lowongan);
        return view('akb.lowongan.edit', compact('lowongan'));
    }

    public function update(Request $request, InformasiLowongan $lowongan)
    {
        $this->authorize('update', $lowongan);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'perusahaan' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'posisi' => 'required|string|max:255',
            'gaji' => 'nullable|string|max:100',
            'kualifikasi' => 'required|string',
            'jenis_pekerjaan' => 'required|in:penuh_waktu,paruh_waktu,magang,kontrak,freelance',
            'batas_pendaftaran' => 'required|date|after:today',
            'link_pendaftaran' => 'required|url',
            'kontak' => 'required|string|max:255',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            // Delete old poster if exists
            if ($lowongan->poster) {
                Storage::disk('public')->delete($lowongan->poster);
            }
            $path = $request->file('poster')->store('lowongan-posters', 'public');
            $validated['poster'] = $path;
        }

        $lowongan->update($validated);

        return redirect()->route('akb.lowongan.index')
            ->with('success', 'Lowongan berhasil diperbarui');
    }

    public function destroy(InformasiLowongan $lowongan)
    {
        $this->authorize('delete', $lowongan);
        
        if ($lowongan->poster) {
            Storage::disk('public')->delete($lowongan->poster);
        }
        
        $lowongan->delete();
        
        return redirect()->route('akb.lowongan.index')
            ->with('success', 'Lowongan berhasil dihapus');
    }
}
