<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TahunAjaranController extends Controller
{
    /**
     * Menampilkan seluruh data tahun ajaran.
     */
    public function index()
    {
        $tahunAjarans = TahunAjaran::orderByDesc('tahun_ajaran')
            ->orderBy('semester')
            ->get();

        return view('tahun_ajaran.index', compact('tahunAjarans'));
    }

    /**
     * Menampilkan formulir tambah tahun ajaran.
     */
    public function create()
    {
        return view('tahun_ajaran.create');
    }

    /**
     * Menyimpan tahun ajaran baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun_ajaran' => [
                'required',
                'regex:/^\d{4}\/\d{4}$/',
                Rule::unique('tahun_ajarans')
                    ->where('semester', $request->semester),
            ],
            'semester' => 'required|in:Ganjil,Genap',
        ], [
            'tahun_ajaran.required' => 'Tahun ajaran wajib diisi.',
            'tahun_ajaran.regex' => 'Format tahun ajaran harus seperti 2026/2027.',
            'tahun_ajaran.unique' => 'Tahun ajaran dan semester tersebut sudah tersedia.',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.in' => 'Semester tidak valid.',
        ]);

        TahunAjaran::create([
            'tahun_ajaran' => $validated['tahun_ajaran'],
            'semester' => $validated['semester'],
            'aktif' => 0,
        ]);

        return redirect()
            ->route('tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit tahun ajaran.
     */
    public function edit($id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);

        return view('tahun_ajaran.edit', compact('tahunAjaran'));
    }

    /**
     * Memperbarui data tahun ajaran.
     */
    public function update(Request $request, $id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);

        $validated = $request->validate([
            'tahun_ajaran' => [
                'required',
                'regex:/^\d{4}\/\d{4}$/',
                Rule::unique('tahun_ajarans')
                    ->ignore($tahunAjaran->id)
                    ->where('semester', $request->semester),
            ],
            'semester' => 'required|in:Ganjil,Genap',
        ], [
            'tahun_ajaran.required' => 'Tahun ajaran wajib diisi.',
            'tahun_ajaran.regex' => 'Format tahun ajaran harus seperti 2026/2027.',
            'tahun_ajaran.unique' => 'Tahun ajaran dan semester tersebut sudah tersedia.',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.in' => 'Semester tidak valid.',
        ]);

        $tahunAjaran->update([
            'tahun_ajaran' => $validated['tahun_ajaran'],
            'semester' => $validated['semester'],
        ]);

        return redirect()
            ->route('tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    /**
     * Mengaktifkan tahun ajaran.
     */
    public function aktifkan($id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);

        DB::transaction(function () use ($tahunAjaran) {
            TahunAjaran::where('aktif', 1)
                ->update(['aktif' => 0]);

            $tahunAjaran->update(['aktif' => 1]);
        });

        return redirect()
            ->route('tahun-ajaran.index')
            ->with(
                'success',
                'Tahun ajaran ' . $tahunAjaran->tahun_ajaran .
                ' Semester ' . $tahunAjaran->semester .
                ' berhasil diaktifkan.'
            );
    }

    /**
     * Menghapus tahun ajaran.
     */
    public function destroy($id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);

        if ($tahunAjaran->aktif == 1) {
            return redirect()
                ->route('tahun-ajaran.index')
                ->with('error', 'Tahun ajaran yang sedang aktif tidak boleh dihapus.');
        }

        $memilikiData =
            $tahunAjaran->tujuanPembelajarans()->exists() ||
            $tahunAjaran->nilaiFormatifs()->exists() ||
            $tahunAjaran->nilaiSumatifs()->exists() ||
            $tahunAjaran->sikapPresensis()->exists();

        if ($memilikiData) {
            return redirect()
                ->route('tahun-ajaran.index')
                ->with('error', 'Tahun ajaran tidak dapat dihapus karena sudah memiliki data terkait.');
        }

        $tahunAjaran->delete();

        return redirect()
            ->route('tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil dihapus.');
    }
}
