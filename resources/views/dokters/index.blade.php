@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h4>Daftar Dokter</h4>
                    <a href="{{ route('dokters.create') }}" class="btn btn-primary btn-sm">Tambah Dokter</a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Dokter</th>
                                <th>Poli</th>
                                <th>Hari Praktik</th>
                                <th>Jam Praktik</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dokters as $dokter)
                            <tr>
                                <td>{{ $dokter->id }}</td>
                                <td>{{ $dokter->name }}</td>
                                <td>{{ $dokter->poli->name }}</td>
                                <td>{{ $dokter->schedule_day }}</td>
                                <td>{{ $dokter->start_time }} - {{ $dokter->end_time }}</td>
                                <td>
                                    <a href="{{ route('dokters.edit', $dokter) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('dokters.destroy', $dokter) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
