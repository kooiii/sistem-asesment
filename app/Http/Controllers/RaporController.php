<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\TujuanPembelajaran;
use App\Models\NilaiFormatif;
use App\Models\NilaiSumatif;
use App\Models\SikapPresensi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class RaporController extends Controller
{
    /**
     * Daftar siswa untuk melihat rapor.
     * Hanya Admin yang dapat mengakses.
     */
    public function index()
    {
        if (session('role') !== 'admin') {
            abort(403);
        }

        $tahun = TahunAjaran::where('aktif', true)->first();

        if (!$tahun) {
            return back()->with(
                'error',
                'Tahun ajaran aktif belum tersedia.'
            );
        }

        $siswas = Siswa::with('kelas')
            ->orderBy('nama')
            ->get();

        return view('rapor.index', compact(
            'tahun',
            'siswas'
        ));
    }


    /**
     * Menampilkan rapor lengkap siswa.
     */
    public function show(Request $request, $id)
    {
        if (session('role') !== 'admin') {
            abort(403);
        }

        $data = $this->getDataRapor($id);

        return view('rapor.show', $data);
    }


    /**
     * Menghasilkan PDF rapor lengkap siswa.
     */
    public function pdf(Request $request, $id)
    {
        if (session('role') !== 'admin') {
            abort(403);
        }

        $data = $this->getDataRapor($id);

        $pdf = Pdf::loadView('rapor.pdf', $data)
            ->setPaper('A4', 'portrait');

        return $pdf->download(
            'Rapor_' . $data['siswa']->nama . '.pdf'
        );
    }


    /**
     * Mengambil seluruh data penilaian siswa.
     */
    private function getDataRapor($id)
    {
        $tahun = TahunAjaran::where('aktif', true)
            ->firstOrFail();

        $siswa = Siswa::with('kelas')
            ->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | MATA PELAJARAN BERDASARKAN TP
        |--------------------------------------------------------------------------
        */

        $tujuans = TujuanPembelajaran::with([
            'mapel',
            'guru'
        ])
            ->where('kelas_id', $siswa->kelas_id)
            ->where('tahun_ajaran_id', $tahun->id)
            ->get();

        // Kelompokkan TP berdasarkan mata pelajaran.
        $kelompokMapel = $tujuans->groupBy('mapel_id');

        $raporMapel = collect();


        /*
        |--------------------------------------------------------------------------
        | NILAI SIKAP DAN PRESENSI
        |--------------------------------------------------------------------------
        */

        $sikap = SikapPresensi::where([
            'siswa_id' => $siswa->id,
            'tahun_ajaran_id' => $tahun->id
        ])->first();

        $nilaiSikap = $sikap->sikap ?? 0;
        $nilaiPresensi = $sikap->presensi ?? 0;

        $nilaiSikapPresensi = round(
            ($nilaiSikap + $nilaiPresensi) / 2,
            2
        );


        /*
        |--------------------------------------------------------------------------
        | MENGHITUNG NILAI SETIAP MATA PELAJARAN
        |--------------------------------------------------------------------------
        */

        foreach ($kelompokMapel as $mapelId => $dataTp) {

            $mapel = $dataTp->first()->mapel;

            if (!$mapel) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | GURU PENGAMPU
            |--------------------------------------------------------------------------
            */

            $guru = $dataTp->pluck('guru')
                ->filter()
                ->unique('id')
                ->first();


            /*
            |--------------------------------------------------------------------------
            | NILAI FORMATIF
            |--------------------------------------------------------------------------
            */

            $formatif = NilaiFormatif::whereHas(
                'tp',
                function ($query) use ($mapelId, $siswa, $tahun) {
                    $query->where('mapel_id', $mapelId)
                        ->where('kelas_id', $siswa->kelas_id)
                        ->where('tahun_ajaran_id', $tahun->id);
                }
            )
                ->where('siswa_id', $siswa->id)
                ->where('tahun_ajaran_id', $tahun->id)
                ->avg('nilai') ?? 0;


            /*
            |--------------------------------------------------------------------------
            | NILAI STS
            |--------------------------------------------------------------------------
            */

            $sts = NilaiSumatif::where([
                'siswa_id' => $siswa->id,
                'mapel_id' => $mapelId,
                'tahun_ajaran_id' => $tahun->id,
                'jenis' => 'STS'
            ])->value('nilai') ?? 0;


            /*
            |--------------------------------------------------------------------------
            | NILAI SAS
            |--------------------------------------------------------------------------
            */

            $sas = NilaiSumatif::where([
                'siswa_id' => $siswa->id,
                'mapel_id' => $mapelId,
                'tahun_ajaran_id' => $tahun->id,
                'jenis' => 'SAS'
            ])->value('nilai') ?? 0;


            /*
            |--------------------------------------------------------------------------
            | NILAI AKHIR
            |--------------------------------------------------------------------------
            */

            $nilaiAkhir = round(
                ($formatif * 0.50) +
                ($sts * 0.15) +
                ($sas * 0.20) +
                ($nilaiSikapPresensi * 0.15),
                2
            );


            /*
            |--------------------------------------------------------------------------
            | PREDIKAT
            |--------------------------------------------------------------------------
            */

            if ($nilaiAkhir >= 90) {
                $predikat = 'A';
                $deskripsi = 'Sangat Baik';
            } elseif ($nilaiAkhir >= 80) {
                $predikat = 'B';
                $deskripsi = 'Baik';
            } elseif ($nilaiAkhir >= 70) {
                $predikat = 'C';
                $deskripsi = 'Cukup';
            } else {
                $predikat = 'D';
                $deskripsi = 'Perlu Bimbingan';
            }


            /*
            |--------------------------------------------------------------------------
            | SIMPAN HASIL PER MATA PELAJARAN
            |--------------------------------------------------------------------------
            */

            $raporMapel->push((object) [
                'mapel' => $mapel,
                'guru' => $guru,
                'formatif' => round($formatif, 2),
                'sts' => $sts,
                'sas' => $sas,
                'nilaiAkhir' => $nilaiAkhir,
                'predikat' => $predikat,
                'deskripsi' => $deskripsi,
            ]);
        }


        // Urutkan mata pelajaran berdasarkan nama.
        $raporMapel = $raporMapel
            ->sortBy('mapel.nama_mapel')
            ->values();


        return compact(
            'tahun',
            'siswa',
            'sikap',
            'nilaiSikap',
            'nilaiPresensi',
            'nilaiSikapPresensi',
            'raporMapel'
        );
    }
}
