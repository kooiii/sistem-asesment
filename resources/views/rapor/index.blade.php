
@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h3>Rapor Semester</h3>

            <small class="text-muted">
                Tahun Ajaran: {{ $tahun->tahun_ajaran }}
                - Semester {{ $tahun->semester }}
            </small>
        </div>

        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
            ← Kembali
        </a>

    </div>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card card-custom">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($siswas as $siswa)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $siswa->nama }}</td>

                                <td>
                                    {{ $siswa->kelas->nama_kelas ?? '-' }}
                                </td>

                                <td>
                                    <a href="{{ route('rapor.show', $siswa->id) }}"
                                       class="btn btn-primary btn-sm">

                                        <i class="fa fa-file-text"></i>
                                        Lihat Rapor

                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center">
                                    Belum ada data siswa.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection
