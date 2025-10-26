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
    }

    public function index()
    {
        $user = auth()->user();
        
        // Only HRD can access this
        if ($user->role === 'hrd') {
            // For HRD users, fetch lowongan by hrd_id
            $hrdData = $user->hrdData;
            $lowongans = InformasiLowongan::where('hrd_id', $hrdData->id)
                ->latest()
                ->paginate(10);
        } else {
            // Non-HRD users cannot access lowongan management
            abort(403, 'Unauthorized action.');
        }
            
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
        $user = auth()->user();
        
        // Only HRD can create lowongan
        if ($user->role === 'hrd') {
            $validated['hrd_id'] = $user->hrdData->id;
        } else {
            abort(403, 'Unauthorized action.');
        }
        
        $validated['jenis_lowongan'] = 'dalam_negeri';
        $validated['keterangan'] = 'Diproses'; // Default keterangan for HRD-submitted lowongan

        // Create the lowongan
        InformasiLowongan::create($validated);

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil ditambahkan dan sedang menunggu persetujuan admin.');
    }

    public function edit($id)
    {
        // Find the lowongan by ID
        $lowongan = InformasiLowongan::findOrFail($id);
        $user = auth()->user();
        
        // Check if the current user is the owner of the lowongan (HRD only)
        if ($user->role !== 'hrd' || !$user->hrdData || $user->hrdData->id !== $lowongan->hrd_id) {
            return redirect()->route('hrd.lowongan.index')
                ->with('error', 'Anda tidak memiliki izin untuk mengedit lowongan ini.');
        }
        
        return view('akb.lowongan.edit', compact('lowongan'));
    }

    public function update(Request $request, $id)
    {
        // Find the lowongan by ID
        $lowongan = InformasiLowongan::findOrFail($id);
        $user = auth()->user();
        
        // Check if the current user is the owner of the lowongan (HRD only)
        if ($user->role !== 'hrd' || !$user->hrdData || $user->hrdData->id !== $lowongan->hrd_id) {
            return redirect()->route('hrd.lowongan.index')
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
        
        // Preserve the hrd_id when updating
        $validated['hrd_id'] = $lowongan->hrd_id;
        
        // For HRD users, set needs_verification to true and reset keterangan
        if ($user->role === 'hrd') {
            $validated['needs_verification'] = true;
            $validated['keterangan'] = 'Diproses';
            $validated['rejection_reason'] = null; // Clear any previous rejection reason
        } else {
            // For admin users, keep the existing keterangan if not changed
            if (!isset($validated['keterangan']) || $lowongan->status !== $validated['status']) {
                $validated['keterangan'] = 'Diproses';
            } else {
                $validated['keterangan'] = $lowongan->keterangan;
            }
        }

        $lowongan->update($validated);

        $message = $user->role === 'hrd' 
            ? 'Perubahan lowongan berhasil disimpan dan menunggu verifikasi admin.'
            : 'Lowongan berhasil diperbarui';

        return redirect()->route('hrd.lowongan.index')
            ->with('success', $message);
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
