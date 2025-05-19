<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PengaduanController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $pengaduan = Auth::user()->pengaduan()->latest()->paginate(10);
        return view('pengaduan.index', compact('pengaduan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pengaduan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $pengaduan = new Pengaduan();
        $pengaduan->user_id = Auth::id();
        $pengaduan->judul = $validated['judul'];
        $pengaduan->deskripsi = $validated['deskripsi'];
        
        // Ambil data user
        $user = Auth::user();
        $pengaduan->nama_pelapor = $user->name;
        $pengaduan->nik = $user->nik ?? '';
        $pengaduan->kecamatan = $user->kecamatan ?? '';
        $pengaduan->kelurahan = $user->kelurahan ?? '';
        $pengaduan->no_telepon = $user->phone ?? '';
        
        // Handle file upload
        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('pengaduan', $filename, 'public');
            $pengaduan->lampiran_path = $path;
        }
        
        $pengaduan->save();
        
        return redirect()->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil dikirim. Terima kasih atas laporan Anda.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $pengaduan = Pengaduan::where('user_id', Auth::id())->findOrFail($id);
        return view('pengaduan.show', compact('pengaduan'));
    }

    /**
     * Download lampiran pengaduan
     */
    public function downloadLampiran($id)
    {
        $pengaduan = Pengaduan::where('user_id', Auth::id())->findOrFail($id);
        
        if (!$pengaduan->lampiran_path) {
            abort(404);
        }
        
        return Storage::disk('public')->download($pengaduan->lampiran_path);
    }
}
