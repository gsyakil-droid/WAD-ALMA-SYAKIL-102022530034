<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PesertaController extends Controller
{
    /**
     * Menampilkan daftar peserta (Read / Index) dengan pencarian & statistik.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Peserta::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('institution', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('event', 'like', "%{$search}%");
            });
        }

        $pesertas = $query->orderBy('id', 'desc')->get();

        // Statistik ringkas untuk dashboard cards
        $totalPeserta = Peserta::count();
        $kampusCount = Peserta::where(function ($q) {
            $q->where('institution', 'like', '%universitas%')
              ->orWhere('institution', 'like', '%institut%')
              ->orWhere('institution', 'like', '%politeknik%')
              ->orWhere('institution', 'like', '%kampus%')
              ->orWhere('institution', 'like', '%itb%')
              ->orWhere('institution', 'like', '%telkom%');
        })->count();
        $instansiCount = max(0, $totalPeserta - $kampusCount);

        return view('peserta.index', compact('pesertas', 'search', 'totalPeserta', 'kampusCount', 'instansiCount'));
    }

    /**
     * Menampilkan form input untuk tambah peserta baru (Create).
     */
    public function create()
    {
        return view('peserta.create');
    }

    /**
     * Menyimpan data peserta baru ke database (Store).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'        => 'required|string|max:100',
            'institution' => 'nullable|string|max:150',
            'department'  => 'nullable|string|max:100',
            'phone'       => 'nullable|string|max:25',
            'email'       => 'nullable|email|max:100',
            'event'       => 'nullable|string|max:150',
            'bio'         => 'nullable|string',
        ], [
            'nama.required' => 'Nama lengkap peserta wajib diisi.',
            'email.email'   => 'Format alamat email tidak valid.',
        ]);

        Peserta::create($validated);

        return redirect()->route('peserta.index')->with('success', 'Data peserta baru berhasil ditambahkan ke database!');
    }

    /**
     * Menampilkan detail profil peserta tertentu (Show).
     */
    public function show($id)
    {
        $peserta = Peserta::findOrFail($id);
        return view('peserta.show', compact('peserta'));
    }

    /**
     * Menampilkan form edit untuk data peserta (Edit).
     */
    public function edit($id)
    {
        $peserta = Peserta::findOrFail($id);
        return view('peserta.edit', compact('peserta'));
    }

    /**
     * Memperbarui data peserta di database (Update).
     */
    public function update(Request $request, $id)
    {
        $peserta = Peserta::findOrFail($id);

        $validated = $request->validate([
            'nama'        => 'required|string|max:100',
            'institution' => 'nullable|string|max:150',
            'department'  => 'nullable|string|max:100',
            'phone'       => 'nullable|string|max:25',
            'email'       => 'nullable|email|max:100',
            'event'       => 'nullable|string|max:150',
            'bio'         => 'nullable|string',
        ], [
            'nama.required' => 'Nama lengkap peserta wajib diisi.',
            'email.email'   => 'Format alamat email tidak valid.',
        ]);

        $peserta->update($validated);

        return redirect()->route('peserta.index')->with('success', "Data peserta \"{$peserta->nama}\" berhasil diperbarui!");
    }

    /**
     * Menghapus data peserta dari database (Delete / Destroy).
     * Dibatasi otorisasi: hanya Admin yang diizinkan menghapus.
     */
    public function destroy($id)
    {
        // Pengecekan otorisasi lewat Gate
        if (!Gate::allows('delete-peserta')) {
            abort(403, 'Akses ditolak: Hanya role Admin yang memiliki izin untuk menghapus data peserta.');
        }

        $peserta = Peserta::findOrFail($id);
        $nama = $peserta->nama;
        $peserta->delete();

        return redirect()->route('peserta.index')->with('success', "Data peserta \"{$nama}\" berhasil dihapus dari sistem!");
    }
}
