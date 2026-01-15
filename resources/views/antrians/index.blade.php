@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>{{ auth()->user()->isAdmin() ? 'Daftar Semua Antrian' : 'Riwayat Antrian Saya' }}</h4>
                    @if(auth()->user()->role === 'user')
                        <a href="{{ route('antrians.create') }}" class="btn btn-primary btn-sm">Daftar Antrian Baru</a>
                    @else
                        <a href="{{ route('antrians.panggil') }}" class="btn btn-success btn-sm">Panggil Berikutnya</a>
                    @endif
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('info'))
                        <div class="alert alert-info">{{ session('info') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    @if(auth()->user()->isAdmin())
                                        <th>Pasien</th>
                                    @endif
                                    <th>No. Antrian</th>
                                    <th>Dokter</th>
                                    <th>Poli</th>
                                    <th>Tanggal</th>
                                    <th>Keluhan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($antrians as $antrian)
                                <tr>
                                    @if(auth()->user()->isAdmin())
                                        <td>{{ $antrian->user->name }}</td>
                                    @endif
                                    <td>
                                        <span class="badge bg-primary fs-6">#{{ $antrian->nomor_antrian }}</span>
                                    </td>
                                    <td>{{ $antrian->dokter->name }}</td>
                                    <td>{{ $antrian->dokter->poli->name }}</td>
                                    <td>{{ $antrian->tanggal_kunjungan->format('d/m/Y') }}</td>
                                    <td>{{ Str::limit($antrian->keluhan, 30) }}</td>
                                    <td>
                                        @if($antrian->status == 'WAITING')
                                            <span class="badge bg-warning">Menunggu</span>
                                        @elseif($antrian->status == 'CALLED')
                                            <span class="badge bg-info">Dipanggil</span>
                                        @elseif($antrian->status == 'DONE')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-danger">Dibatalkan</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('antrians.edit', $antrian) }}" class="btn btn-sm btn-warning">Ubah Status</a>
                                        @elseif($antrian->status == 'WAITING')
                                            <form action="{{ route('antrians.destroy', $antrian) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Batalkan antrian ini?')">Batalkan</button>
                                            </form>
                                        @endif
                                        <a href="{{ route('antrians.show', $antrian) }}" class="btn btn-sm btn-info">Detail</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}" class="text-center">Tidak ada antrian</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
