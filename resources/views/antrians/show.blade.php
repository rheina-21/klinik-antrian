@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Detail Antrian #{{ $antrian->nomor_antrian }}</h4>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nomor Antrian:</strong></p>
                            <h1 class="display-4 text-center text-primary">#{{ $antrian->nomor_antrian }}</h1>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Status:</strong></p>
                            @if($antrian->status == 'WAITING')
                                <h4><span class="badge bg-warning">Menunggu</span></h4>
                            @elseif($antrian->status == 'CALLED')
                                <h4><span class="badge bg-info">Dipanggil</span></h4>
                            @elseif($antrian->status == 'DONE')
                                <h4><span class="badge bg-success">Selesai</span></h4>
                            @else
                                <h4><span class="badge bg-danger">Dibatalkan</span></h4>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nama Pasien:</strong><br>{{ $antrian->user->name }}</p>
                            <p><strong>Email:</strong><br>{{ $antrian->user->email }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Dokter:</strong><br>{{ $antrian->dokter->name }}</p>
                            <p><strong>Poli:</strong><br>{{ $antrian->dokter->poli->name }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Tanggal Kunjungan:</strong><br>{{ $antrian->tanggal_kunjungan->format('d F Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Jam Praktik Dokter:</strong><br>{{ $antrian->dokter->start_time }} - {{ $antrian->dokter->end_time }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <p><strong>Keluhan:</strong></p>
                            <div class="border p-3 bg-light">
                                {{ $antrian->keluhan }}
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <p><strong>Tanggal Pendaftaran:</strong> {{ $antrian->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('antrians.index') }}" class="btn btn-secondary">Kembali</a>
                        @if(!auth()->user()->isAdmin() && $antrian->status == 'WAITING')
                            <form action="{{ route('antrians.destroy', $antrian) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Batalkan antrian ini?')">Batalkan Antrian</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
