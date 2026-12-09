@extends('layouts.app')

@section('title', $permintaan ? 'Edit Permintaan' : 'Buat Permintaan')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2>{{ $permintaan ? 'Edit Permintaan '.$permintaan->nomor : 'Buat Permintaan Baru' }}</h2>
        </div>

        <form method="POST"
              action="{{ $permintaan ? route('permintaan.update', $permintaan) : route('permintaan.store') }}"
              enctype="multipart/form-data"
              class="form">
            @csrf
            @if ($permintaan)
                @method('PUT')
            @endif

            <div class="field">
                <label for="judul">Judul</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $permintaan?->judul) }}" required>
                @error('judul') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="jenis">Jenis Permintaan</label>
                <select id="jenis" name="jenis" required>
                    <option value="">Pilih jenis</option>
                    @foreach ($jenis as $opsi)
                        <option value="{{ $opsi->value }}" @selected(old('jenis', $permintaan?->jenis?->value) === $opsi->value)>
                            {{ $opsi->label() }}
                        </option>
                    @endforeach
                </select>
                @error('jenis') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="deskripsi">Deskripsi Kebutuhan</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi', $permintaan?->deskripsi) }}</textarea>
                @error('deskripsi') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="target_tanggal">Target Tanggal</label>
                <input type="date" id="target_tanggal" name="target_tanggal"
                       value="{{ old('target_tanggal', $permintaan?->target_tanggal?->format('Y-m-d')) }}" required>
                @error('target_tanggal') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="lampiran">Lampiran (opsional)</label>
                <input type="file" id="lampiran" name="lampiran" accept=".pdf,.jpg,.jpeg,.png">
                <small class="hint">Format PDF, JPG, PNG. Maksimal 2 MB.</small>
                @error('lampiran') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-actions">
                <a href="{{ $permintaan ? route('permintaan.show', $permintaan) : route('permintaan.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
@endsection
