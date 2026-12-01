
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body p-4">

            <div class="mb-4">
                <h4 class="fw-bold mb-1">Ajukan Peminjaman</h4>
                <p class="text-muted mb-0">
                    Silakan lengkapi formulir pengajuan peminjaman fasilitas kampus.
                </p>
            </div>

            <form method="POST" action="/borrowings">
                @csrf

                <div class="row g-3">

                    {{-- Pilih Fasilitas --}}
                    <div class="col-md-6">
                        <label for="facility_id" class="form-label">
                            Fasilitas
                        </label>

                        <select
                            class="form-control @error('facility_id') is-invalid @enderror"
                            id="facility_id"
                            name="facility_id"
                            required
                        >
                            <option value="">-- Pilih Fasilitas --</option>

                            @foreach($facilities as $f)
                                <option
                                    value="{{ $f->id }}"
                                    @selected(old('facility_id') == $f->id)
                                >
                                    {{ $f->name }} ({{ $f->units }} unit)
                                </option>
                            @endforeach
                        </select>

                        @error('facility_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Jumlah Unit --}}
                    <div class="col-md-6">
                        <label for="units" class="form-label">
                            Jumlah Unit
                        </label>

                        <input
                            type="number"
                            class="form-control @error('units') is-invalid @enderror"
                            id="units"
                            name="units"
                            min="1"
                            value="{{ old('units', 1) }}"
                            required
                        >

                        @error('units')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Waktu Mulai --}}
                    <div class="col-md-6">
                        <label for="start_at" class="form-label">
                            Waktu Mulai
                        </label>

                        <input
                            type="datetime-local"
                            class="form-control @error('start_at') is-invalid @enderror"
                            id="start_at"
                            name="start_at"
                            value="{{ old('start_at') }}"
                            required
                        >

                        @error('start_at')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Waktu Selesai --}}
                    <div class="col-md-6">
                        <label for="end_at" class="form-label">
                            Waktu Selesai
                        </label>

                        <input
                            type="datetime-local"
                            class="form-control @error('end_at') is-invalid @enderror"
                            id="end_at"
                            name="end_at"
                            value="{{ old('end_at') }}"
                            required
                        >

                        @error('end_at')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Tujuan Peminjaman --}}
                    <div class="col-12">
                        <label for="purpose" class="form-label">
                            Tujuan / Nama Kegiatan
                        </label>

                        <input
                            type="text"
                            class="form-control @error('purpose') is-invalid @enderror"
                            id="purpose"
                            name="purpose"
                            value="{{ old('purpose') }}"
                            placeholder="Masukkan tujuan peminjaman atau nama kegiatan"
                            required
                        >

                        @error('purpose')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                </div>

                {{-- Tombol Aksi --}}
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        Kirim Pengajuan
                    </button>

                    <a href="/borrowings" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
