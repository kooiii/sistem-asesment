
@extends('layouts.app')

@section('content')

<div class="container">

    {{-- HEADER --}}
    <div class="mb-4">

        <h3 class="mb-1">Edit Tahun Ajaran</h3>

        <p class="text-muted mb-0">
            Perbarui informasi tahun ajaran dan semester pembelajaran.
        </p>

    </div>

    {{-- NOTIFIKASI VALIDASI --}}
    @if($errors->any())

        <div class="alert alert-danger alert-dismissible fade show">

            <strong>Terjadi kesalahan:</strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    <div class="card shadow-sm">

        <div class="card-header bg-warning">

            <h5 class="mb-0">
                <i class="fas fa-edit me-2"></i>
                Form Edit Tahun Ajaran
            </h5>

        </div>

        <div class="card-body">

            <form action="{{ route('tahun-ajaran.update', $tahunAjaran->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- TAHUN AJARAN --}}
                <div class="mb-3">

                    <label for="tahun_ajaran" class="form-label">
                        Tahun Ajaran
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="tahun_ajaran"
                           id="tahun_ajaran"
                           class="form-control @error('tahun_ajaran') is-invalid @enderror"
                           value="{{ old('tahun_ajaran', $tahunAjaran->tahun_ajaran) }}"
                           placeholder="Contoh: 2026/2027"
                           pattern="[0-9]{4}/[0-9]{4}"
                           maxlength="9"
                           required>

                    @error('tahun_ajaran')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted">
                        Gunakan format tahun ajaran, misalnya 2026/2027.
                    </small>

                </div>

                {{-- SEMESTER --}}
                <div class="mb-3">

                    <label for="semester" class="form-label">
                        Semester
                        <span class="text-danger">*</span>
                    </label>

                    <select name="semester"
                            id="semester"
                            class="form-select @error('semester') is-invalid @enderror"
                            required>

                        <option value="">-- Pilih Semester --</option>

                        <option value="Ganjil"
                            {{ old('semester', $tahunAjaran->semester) == 'Ganjil' ? 'selected' : '' }}>
                            Ganjil
                        </option>

                        <option value="Genap"
                            {{ old('semester', $tahunAjaran->semester) == 'Genap' ? 'selected' : '' }}>
                            Genap
                        </option>

                    </select>

                    @error('semester')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- INFORMASI STATUS --}}
                <div class="alert alert-info">

                    <i class="fas fa-info-circle me-2"></i>

                    Status periode saat ini:

                    @if($tahunAjaran->aktif == 1)

                        <strong class="text-success">Aktif</strong>

                    @else

                        <strong class="text-secondary">Tidak Aktif</strong>

                    @endif

                    <br>

                    Mengedit informasi tidak akan mengubah status aktif
                    tahun ajaran.

                </div>

                {{-- TOMBOL --}}
                <div class="d-flex justify-content-between">

                    <a href="{{ route('tahun-ajaran.index') }}"
                       class="btn btn-secondary">

                        <i class="fas fa-arrow-left me-1"></i>
                        Kembali

                    </a>

                    <button type="submit" class="btn btn-warning">

                        <i class="fas fa-save me-1"></i>
                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
