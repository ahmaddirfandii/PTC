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
        // Fetch job listings created by the current user based on user_id field
        $lowongans = InformasiLowongan::where('user_id', auth()->id())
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
            'deskripsi' => 'required|string',
            'kualifikasi' => 'required|string',
            'jenis_pekerjaan' => 'required|in:penuh_waktu,paruh_waktu,magang,kontrak,freelance',
            'tanggal' => 'required|date',
            'batas_pendaftaran' => 'required|date|after:today',
            'link_pendaftaran' => 'required|url',
            'kontak' => 'required|string|max:255',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:aktif,ditutup',
        ]);

        // Handle file upload if poster is present
        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('lowongan-posters', 'public');
            $validated['poster'] = $path;
        }

        // Set default values for required fields
        // For AKB users, we don't set admin_id - this should only be set for admin/superadmin users
        // We'll use user_id instead to track who created the lowongan
        $validated['user_id'] = auth()->id(); // Store the user ID in user_id field instead
        $validated['jenis_lowongan'] = 'dalam_negeri';
        $validated['keterangan'] = 'Diproses'; // Default keterangan for AKB-submitted lowongan

        // Create the lowongan
        InformasiLowongan::create($validated);

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil ditambahkan dan sedang menunggu persetujuan admin.');
    }

    public function edit($id)
    {
        // Find the lowongan by ID
        $lowongan = InformasiLowongan::findOrFail($id);
        
        // Check if the current user is the owner of the lowongan
        // For AKB users, we check user_id field
        if (auth()->id() !== $lowongan->user_id) {
            return redirect()->route('lowongan.index')
                ->with('error', 'Anda tidak memiliki izin untuk mengedit lowongan ini.');
        }
        
        return view('akb.lowongan.edit', compact('lowongan'));
    }

    public function update(Request $request, $id)
    {
        // Find the lowongan by ID
        $lowongan = InformasiLowongan::findOrFail($id);
        
        // Check if the current user is the owner of the lowongan
        // For AKB users, we check user_id field
        if (auth()->id() !== $lowongan->user_id) {
            return redirect()->route('lowongan.index')
                ->with('error', 'Anda tidak memiliki izin untuk mengedit lowongan ini.');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'perusahaan' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'posisi' => 'required|string|max:255',
            'gaji' => 'nullable|string|max:100',
            'deskripsi' => 'required|string',
            'kualifikasi' => 'required|string',
            'jenis_pekerjaan' => 'required|in:penuh_waktu,paruh_waktu,magang,kontrak,freelance',
            'tanggal' => 'required|date',
            'batas_pendaftaran' => 'required|date|after:today',
            'link_pendaftaran' => 'required|url',
            'kontak' => 'required|string|max:255',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:aktif,ditutup',
        ]);

        if ($request->hasFile('poster')) {
            // Delete old poster if exists
            if ($lowongan->poster) {
                Storage::disk('public')->delete($lowongan->poster);
            }
            $path = $request->file('poster')->store('lowongan-posters', 'public');
            $validated['poster'] = $path;
        }
        
        // Preserve the user_id when updating
        $validated['user_id'] = $lowongan->user_id;
        
        // If keterangan is not set or if the status has changed, set keterangan to 'Diproses'
        if (!isset($lowongan->keterangan) || $lowongan->status !== $validated['status']) {
            $validated['keterangan'] = 'Diproses'; // Reset to 'Diproses' when status changes
        } else {
            // Keep the existing keterangan
            $validated['keterangan'] = $lowongan->keterangan;
        }

        $lowongan->update($validated);

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil diperbarui');
    }

    public function destroy(InformasiLowongan $lowongan)
    {
        $this->authorize('delete', $lowongan);
        
        if ($lowongan->poster) {
            Storage::disk('public')->delete($lowongan->poster);
        }
        
        $lowongan->delete();
        
        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil dihapus');
    }
}
