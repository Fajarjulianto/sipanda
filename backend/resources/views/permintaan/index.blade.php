@extends('layouts.app')

@section('title', 'Daftar Permintaan')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2>Daftar Permintaan</h2>
            @if (auth()->user()->peran === \App\Enums\PeranUser::Operator)
                <a href="{{ route('permintaan.create') }}" class="btn btn-primary">Buat Permintaan</a>
            @endif
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Judul</th>
                        <th>Perangkat Daerah</th>
                        <th>Pemohon</th>
                        <th>Developer</th>
                        <th>Jenis</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th>Target</th>
                        <th>Diajukan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($permintaan as $item)
                        <tr>
                            <td><a href="{{ route('permintaan.show', $item) }}">{{ $item->nomor }}</a></td>
                            <td>{{ $item->judul }}</td>
                            <td>{{ $item->perangkatDaerah?->nama }}</td>
                            <td>{{ $item->pemohon?->nama }}</td>
                            <td>{{ $item->developer?->nama ?? '-' }}</td>
                            <td>{{ $item->jenis->label() }}</td>
                            <td>
                                @if ($item->prioritas)
                                    <span class="badge badge-{{ $item->prioritas->badge() }}">{{ $item->prioritas->label() }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td><span class="badge badge-{{ $item->status->badge() }}">{{ $item->status->label() }}</span></td>
                            <td>{{ $item->target_tanggal?->format('d-m-Y') ?? '-' }}</td>
                            <td>{{ $item->created_at->format('d-m-Y') }}</td>
                            <td><a href="{{ route('permintaan.show', $item) }}" class="btn btn-outline btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="empty">Belum ada permintaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $permintaan->links() }}
        </div>
    </div>
@endsection
