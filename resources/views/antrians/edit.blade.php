@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Ubah Status Antrian #{{ $antrian->nomor_antrian }}</h4>
                </div>

                <div class="card-body">
                    <p><strong>Pasien:</strong> {{ $antrian->user->name }}</p>
                    <p><strong>Dokter:</strong> {{ $antrian->dokter->name }} - {{ $antrian->dokter->poli->name }}</p>
                    <p><strong>Tanggal:</strong> {{ $antrian->tanggal_kunjungan->format('d/m/Y') }}</p>
                    <p><strong>Keluhan:</strong> {{ $antrian->keluhan }}</p>

                    <form method="POST" action="{{ route('antrians.update', $antrian) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-control @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="WAITING" {{ $antrian->status == 'WAITING' ? 'selected' : '' }}>WAITING - Menunggu</option>
                                <option value="CALLED" {{ $antrian->status == 'CALLED' ? 'selected' : '' }}>CALLED - Dipanggil</option>
                                <option value="DONE" {{ $antrian->status == 'DONE' ? 'selected' : '' }}>DONE - Selesai</option>
                                <option value="CANCELED" {{ $antrian->status == 'CANCELED' ? 'selected' : '' }}>CANCELED - Dibatalkan</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Update Status</button>
                        <a href="{{ route('antrians.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
