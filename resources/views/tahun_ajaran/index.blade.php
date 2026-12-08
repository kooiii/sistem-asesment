
@extends('layouts.app')

@section('content')

<div class="container">

    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- VALIDASI ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="mb-1">Tahun Ajaran</h3>

            <p class="text-muted mb-0">
                Kelola tahun ajaran dan semester pembelajaran.
            </p>
        </div>

        <a href="{{ route('tahun-ajaran.create') }}"
           class="btn btn-primary">

            <i class="fas fa-plus me-1"></i>
            Tambah Tahun Ajaran

        </a>

    </div>

    {{-- INFORMASI TAHUN AJARAN AKTIF --}}
    @php
        $tahunAktif = $tahunAjarans->firstWhere('aktif', 1);
    @endphp

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <div class="d-flex align-items-center">

                <div class="me-3">
                    <i class="fas fa-calendar-check fa-2x text-primary"></i>
                </div>

                <div>
                    <h6 class="text-muted mb-1">Periode Pembelajaran Aktif</h6>

                    @if($tahunAktif)
                        <h5 class="mb-0">
                            {{ $tahunAktif->tahun_ajaran }}
                            - Semester {{ $tahunAktif->semester }}
                        </h5>
                    @else
                        <h5 class="mb-0 text-danger">
                            Belum ada tahun ajaran aktif
                        </h5>
                    @endif

                </div>

            </div>

        </div>

    </div>

    {{-- TABEL TAHUN AJARAN --}}
    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">
                <i class="fas fa-calendar-alt me-2"></i>
                Daftar Tahun Ajaran
            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th width="60" class="text-center">No</th>
                            <th>Tahun Ajaran</th>
                            <th>Semester</th>
                            <th>Status</th>
                            <th width="300" class="text-center">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($tahunAjarans as $tahun)

                            <tr>

                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <strong>{{ $tahun->tahun_ajaran }}</strong>
                                </td>

                                <td>
                                    Semester {{ $tahun->semester }}
                                </td>

                                <td>
                                    @if($tahun->aktif == 1)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">

                                    {{-- AKTIFKAN --}}
                                    @if($tahun->aktif != 1)

                                        <form action="{{ route('tahun-ajaran.aktifkan', $tahun->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Aktifkan {{ $tahun->tahun_ajaran }} Semester {{ $tahun->semester }}? Periode aktif sebelumnya akan dinonaktifkan.')">

                                            @csrf

                                            <button type="submit"
                                                    class="btn btn-success btn-sm mb-1">

                                                <i class="fas fa-check me-1"></i>
                                                Aktifkan

                                            </button>

                                        </form>

                                    @endif

                                    {{-- EDIT --}}
                                    <a href="{{ route('tahun-ajaran.edit', $tahun->id) }}"
                                       class="btn btn-warning btn-sm mb-1">

                                        <i class="fas fa-edit me-1"></i>
                                        Edit

                                    </a>

                                    {{-- HAPUS --}}
                                    <form action="{{ route('tahun-ajaran.destroy', $tahun->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus tahun ajaran {{ $tahun->tahun_ajaran }} Semester {{ $tahun->semester }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm mb-1">

                                            <i class="fas fa-trash me-1"></i>
                                            Hapus

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">

                                    <i class="fas fa-info-circle me-1"></i>
                                    Belum ada data tahun ajaran.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

{{-- AUTO HILANGKAN NOTIFIKASI SETELAH 5 DETIK --}}
<script>
    setTimeout(function () {

        let alerts = document.querySelectorAll('.alert');

        alerts.forEach(function (alert) {

            let bsAlert = bootstrap.Alert.getOrCreateInstance(alert);

            bsAlert.close();

        });

    }, 5000);
</script>

@endsection
