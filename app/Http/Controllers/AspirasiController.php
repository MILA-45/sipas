<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;

class AspirasiController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Daftar Aspirasi';
      
        $kategoriId = $request->get('kategori');
    
        $query = Aspirasi::with(['user', 'kategori'])
            ->orderByRaw("FIELD(status, 'diajukan', 'diproses', 'selesai')")
            ->orderBy('created_at', 'desc');
    
        if (Auth::user()->role === 'admin') {
            if ($kategoriId) {
                $query->where('kategori_id', $kategoriId);
            }
            $aspirasi = $query->get();
        } else {
            $aspirasi = $query
                ->where('user_id', Auth::id())
                ->get();
        }
    
        $kategori = Kategori::all();
    
        return view('aspirasi.index', compact('title', 'aspirasi', 'kategori'));
    }
    
    public function create()
    {
        $title = 'Buat Aspirasi';
        $kategori = Kategori::all();

        return view('aspirasi.create', compact('title', 'kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|max:255',
            'description' => 'required',
            'kategori_id' => 'required|exists:kategori,id',
            'photo'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('aspirasi', 'public');
        }

        Aspirasi::create([
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'description' => $request->description,
            'kategori_id' => $request->kategori_id,
            'status'      => 'diajukan',
            'photo'       => $photoPath,
        ]);

        return redirect()
            ->route('aspirasi.index')
            ->with('success', 'Aspirasi berhasil dibuat.');
    }

    public function show(aspirasi $aspirasi)
    {
        $title = 'Detail Aspirasi';

        if (Auth::user()->role == 'user' && $aspirasi->user_id !== Auth::id()) {
            abort(403);
        }

        return view('aspirasi.show', compact('title', 'aspirasi'));
    }

    public function updateStatus(Request $request, Aspirasi $aspirasi)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:diajukan,diproses,selesai',
        ]);

        $aspirasi->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('aspirasi.index')
            ->with('success', 'Status aspirasi berhasil diperbarui.');
    }
}
