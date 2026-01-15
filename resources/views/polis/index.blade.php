@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Daftar Poli</h4>
                    <a href="{{ route('polis.create') }}" class="btn btn-primary btn-sm">Tambah Poli</a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Poli</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($polis as $poli)
                            <tr>
                                <td>{{ $poli->id }}</td>
                                <td>{{ $poli->name }}</td>
                                <td>
                                    <a href="{{ route('polis.edit', $poli) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('polis.destroy', $poli) }}" method="POST" class="d-inline">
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
