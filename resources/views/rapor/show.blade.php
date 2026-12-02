
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Rapor Siswa</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000;
        }

        h2, h3 {
            text-align: center;
            margin: 0;
        }

        .kop-rapor {
            width: 100%;
            border: none;
            margin-top: 10px;
        }

        .kop-rapor td {
            border: none;
            padding: 5px;
            vertical-align: middle;
            text-align: center;
        }

        .logo-sekolah {
            width: 90px;
            height: 90px;
            object-fit: contain;
        }

        .garis-kop {
            border: none;
            border-top: 3px solid #000;
            margin-top: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table, th, td {
            border: 1px solid #000;
        }

        th, td {
            padding: 8px;
        }

        th {
            background: #f2f2f2;
        }

        .text-center {
            text-align: center;
        }

        .identitas {
            border: none;
            margin-top: 20px;
        }

        .identitas td {
            border: none;
            padding: 4px;
        }

        .footer {
            margin-top: 50px;
            width: 100%;
        }

        .footer td {
            border: none;
            text-align: center;
        }

        .aksi {
            text-align: right;
            margin-bottom: 15px;
        }

        .btn {
            display: inline-block;
            padding: 8px 15px;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn-pdf {
            background: #dc3545;
        }

        .btn-kembali {
            background: #6c757d;
        }
    </style>
</head>

<body>

    <div class="aksi">
        <a href="{{ route('rapor.pdf', $siswa->id) }}"
           class="btn btn-pdf">
            Cetak PDF
        </a>

        <a href="{{ route('rapor.index') }}"
           class="btn btn-kembali">
            Kembali
        </a>
    </div>

    <table class="kop-rapor">
        <tr>
            <td width="120">
                <img src="{{ asset('images/logo-sekolah.png') }}"
                     alt="Logo Sekolah"
                     class="logo-sekolah">
            </td>

            <td>
                <h2>RAPOR HASIL BELAJAR</h2>
                <h3>SMK NEGERI 1 SUNGAI TEBELIAN</h3>
            </td>

            <td width="120"></td>
        </tr>
    </table>

    <hr class="garis-kop">

    <table class="identitas">

        <tr>
            <td width="180">Nama Siswa</td>
            <td width="10">:</td>
            <td>{{ $siswa->nama }}</td>
        </tr>

        <tr>
            <td>Kelas</td>
            <td>:</td>
            <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
        </tr>

        <tr>
            <td>Tahun Ajaran</td>
            <td>:</td>
            <td>
                {{ $tahun->tahun_ajaran }}
                - Semester {{ $tahun->semester }}
            </td>
        </tr>

    </table>


    <h3 style="margin-top: 20px;">
        REKAPITULASI HASIL PENILAIAN
    </h3>

    <table>

        <thead>
            <tr>
                <th width="35">No</th>
                <th>Mata Pelajaran</th>
                <th width="65">Formatif</th>
                <th width="55">STS</th>
                <th width="55">SAS</th>
                <th width="65">Sikap & Presensi</th>
                <th width="65">Nilai Akhir</th>
                <th width="55">Predikat</th>
            </tr>
        </thead>

        <tbody>

            @forelse($raporMapel as $item)

                <tr>
                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $item->mapel->nama_mapel }}
                    </td>

                    <td class="text-center">
                        {{ number_format($item->formatif, 2) }}
                    </td>

                    <td class="text-center">
                        {{ number_format($item->sts, 2) }}
                    </td>

                    <td class="text-center">
                        {{ number_format($item->sas, 2) }}
                    </td>

                    <td class="text-center">
                        {{ number_format($nilaiSikapPresensi, 2) }}
                    </td>

                    <td class="text-center">
                        {{ number_format($item->nilaiAkhir, 2) }}
                    </td>

                    <td class="text-center">
                        {{ $item->predikat }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="8" class="text-center">
                        Belum ada data mata pelajaran untuk siswa ini.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>


    <h3 style="margin-top: 25px;">
        PENILAIAN SIKAP DAN PRESENSI
    </h3>

    <table>
        <tr>
            <th width="50%">Komponen</th>
            <th>Nilai</th>
        </tr>

        <tr>
            <td>Sikap</td>
            <td class="text-center">
                {{ number_format($nilaiSikap, 2) }}
            </td>
        </tr>

        <tr>
            <td>Presensi</td>
            <td class="text-center">
                {{ number_format($nilaiPresensi, 2) }}
            </td>
        </tr>

        <tr>
            <th>Rata-rata Sikap dan Presensi</th>
            <th class="text-center">
                {{ number_format($nilaiSikapPresensi, 2) }}
            </th>
        </tr>
    </table>


    <table class="footer">
        <tr>
            <td></td>

            <td>
                Sintang,
                {{ now()->translatedFormat('d F Y') }}

                <br><br><br><br>

                <strong>Admin</strong>
            </td>
        </tr>
    </table>

</body>
</html>
