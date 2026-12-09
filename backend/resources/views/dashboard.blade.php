@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="grid-stats">
        <div class="card stat">
            <span class="stat-label">Total Permintaan</span>
            <span class="stat-value">{{ $total }}</span>
        </div>
        @foreach (\App\Enums\StatusPermintaan::cases() as $status)
            <div class="card stat">
                <span class="stat-label">
                    <span class="badge badge-{{ $status->badge() }}">{{ $status->label() }}</span>
                </span>
                <span class="stat-value">{{ $ringkasan[$status->value] ?? 0 }}</span>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Permintaan Terbaru</h2>
            <a href="{{ route('permintaan.index') }}" class="btn btn-outline">Lihat Semua</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Target</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($terbaru as $item)
                        <tr>
                            <td><a href="{{ route('permintaan.show', $item) }}">{{ $item->nomor }}</a></td>
                            <td>{{ $item->judul }}</td>
                            <td><span class="badge badge-{{ $item->status->badge() }}">{{ $item->status->label() }}</span></td>
                            <td>{{ $item->target_tanggal?->format('d-m-Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">Belum ada permintaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
