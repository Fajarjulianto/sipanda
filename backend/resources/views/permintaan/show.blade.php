@extends('layouts.app')

@section('title', 'Detail Permintaan')

@php($user = auth()->user())

@section('content')
    <div class="detail-grid">
        <div class="card">
            <div class="card-header">
                <div>
                    <h2>{{ $permintaan->judul }}</h2>
                    <span class="muted">{{ $permintaan->nomor }}</span>
                </div>
                <span class="badge badge-{{ $permintaan->status->badge() }}">{{ $permintaan->status->label() }}</span>
            </div>

            <dl class="detail-list">
                <dt>Jenis</dt>
                <dd>{{ $permintaan->jenis->label() }}</dd>

                <dt>Perangkat Daerah</dt>
                <dd>{{ $permintaan->perangkatDaerah?->nama }}</dd>

                <dt>Pemohon</dt>
                <dd>{{ $permintaan->pemohon?->nama }}</dd>

                <dt>Developer</dt>
                <dd>{{ $permintaan->developer?->nama ?? '-' }}</dd>

                <dt>Prioritas</dt>
                <dd>
                    @if ($permintaan->prioritas)
                        <span class="badge badge-{{ $permintaan->prioritas->badge() }}">{{ $permintaan->prioritas->label() }}</span>
                    @else
                        -
                    @endif
                </dd>

                <dt>Target Tanggal</dt>
                <dd>{{ $permintaan->target_tanggal?->format('d-m-Y') ?? '-' }}</dd>

                <dt>Tanggal Pengajuan</dt>
                <dd>{{ $permintaan->created_at->format('d-m-Y H:i') }}</dd>

                <dt>Deskripsi</dt>
                <dd class="pre-line">{{ $permintaan->deskripsi }}</dd>

                <dt>Lampiran</dt>
                <dd>
                    @forelse ($permintaan->lampiran as $file)
                        <div>{{ $file->nama_file }} <span class="muted">({{ number_format($file->ukuran / 1024, 0) }} KB)</span></div>
                    @empty
                        -
                    @endforelse
                </dd>
            </dl>

            @can('update', $permintaan)
                <div class="form-actions">
                    <a href="{{ route('permintaan.edit', $permintaan) }}" class="btn btn-outline">Edit</a>
                </div>
            @endcan

            @can('delete', $permintaan)
                <form method="POST" action="{{ route('permintaan.destroy', $permintaan) }}"
                      onsubmit="return confirm('Hapus permintaan ini?')" class="inline-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            @endcan
        </div>

        <div class="card">
            <div class="card-header">
                <h2>Riwayat Status</h2>
            </div>

            <ul class="timeline">
                @forelse ($permintaan->riwayatStatus as $riwayat)
                    <li class="timeline-item">
                        <div class="timeline-head">
                            <span class="badge badge-{{ \App\Enums\StatusPermintaan::from($riwayat->status_ke)->badge() }}">
                                {{ \App\Enums\StatusPermintaan::from($riwayat->status_ke)->label() }}
                            </span>
                            <span class="muted">{{ $riwayat->waktu->format('d-m-Y H:i') }}</span>
                        </div>
                        <div class="timeline-meta">
                            {{ $riwayat->user?->nama }}
                            @if ($riwayat->status_dari && $riwayat->status_dari !== $riwayat->status_ke)
                                &middot; {{ \App\Enums\StatusPermintaan::from($riwayat->status_dari)->label() }} &rarr; {{ \App\Enums\StatusPermintaan::from($riwayat->status_ke)->label() }}
                            @endif
                        </div>
                        @if ($riwayat->catatan)
                            <p class="timeline-note">{{ $riwayat->catatan }}</p>
                        @endif
                    </li>
                @empty
                    <li class="empty">Belum ada riwayat.</li>
                @endforelse
            </ul>
        </div>
    </div>

    @if ($user->can('verify', $permintaan) || $user->can('tolak', $permintaan))
        <div class="card">
            <div class="card-header"><h2>Aksi Verifikasi</h2></div>
            <div class="action-row">
                <form method="POST" action="{{ route('permintaan.verifikasi', $permintaan) }}" class="inline-form">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-primary">Verifikasi</button>
                </form>

                <form method="POST" action="{{ route('permintaan.tolak', $permintaan) }}" class="inline-form grow">
                    @csrf
                    @method('PATCH')
                    <input type="text" name="catatan" placeholder="Alasan penolakan (wajib)" value="{{ old('catatan') }}">
                    @error('catatan') <span class="field-error">{{ $message }}</span> @enderror
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </form>
            </div>
        </div>
    @endif

    @can('setujui', $permintaan)
        <div class="card">
            <div class="card-header"><h2>Persetujuan</h2></div>
            <form method="POST" action="{{ route('permintaan.setujui', $permintaan) }}" class="form form-inline">
                @csrf
                @method('PATCH')

                <div class="field">
                    <label for="prioritas">Prioritas</label>
                    <select id="prioritas" name="prioritas" required>
                        <option value="">Pilih prioritas</option>
                        @foreach ($prioritas as $opsi)
                            <option value="{{ $opsi->value }}" @selected(old('prioritas') === $opsi->value)>{{ $opsi->label() }}</option>
                        @endforeach
                    </select>
                    @error('prioritas') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="developer_id">Developer</label>
                    <select id="developer_id" name="developer_id" required>
                        <option value="">Pilih developer</option>
                        @foreach ($developerTersedia as $dev)
                            <option value="{{ $dev->id }}" @selected((string) old('developer_id') === (string) $dev->id)>{{ $dev->nama }}</option>
                        @endforeach
                    </select>
                    @error('developer_id') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Setujui &amp; Tugaskan</button>
            </form>
        </div>
    @endcan

    @can('kerjakan', $permintaan)
        <div class="card">
            <form method="POST" action="{{ route('permintaan.kerjakan', $permintaan) }}" class="inline-form">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-primary">Mulai Pengerjaan</button>
            </form>
        </div>
    @endcan

    @can('catatProgres', $permintaan)
        <div class="card">
            <div class="card-header"><h2>Catatan Progres</h2></div>
            <form method="POST" action="{{ route('permintaan.progres', $permintaan) }}" class="form">
                @csrf
                <div class="field">
                    <textarea name="catatan" rows="3" placeholder="Tulis catatan progres..." required>{{ old('catatan') }}</textarea>
                    @error('catatan') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="btn btn-outline">Simpan Catatan</button>
            </form>
        </div>
    @endcan

    @can('selesaikan', $permintaan)
        <div class="card">
            <div class="card-header"><h2>Selesaikan Pekerjaan</h2></div>
            <form method="POST" action="{{ route('permintaan.selesaikan', $permintaan) }}" class="form">
                @csrf
                @method('PATCH')
                <div class="field">
                    <textarea name="catatan" rows="3" placeholder="Catatan penyelesaian (wajib)" required>{{ old('catatan') }}</textarea>
                    @error('catatan') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="btn btn-primary">Tandai Selesai</button>
            </form>
        </div>
    @endcan
@endsection
