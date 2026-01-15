<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Antrian Klinik') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
                @endif

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold">Daftar Antrian</h3>
                    @if(auth()->user()->role === 'admin')
                        <form action="{{ route('antrians.panggil') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded shadow">Panggil Berikutnya</button>
                        </form>
                    @else
                        <a href="{{ route('antrians.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded shadow">+ Daftar Antrian</a>
                    @endif
                </div>

                <table class="w-full text-left border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-3 border">No. Antrian</th>
                            <th class="p-3 border">Pasien/Dokter</th>
                            <th class="p-3 border">Tanggal</th>
                            <th class="p-3 border">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($antrians as $a)
                        <tr>
                            <td class="p-3 border font-bold text-xl">{{ $a->nomor_antrian }}</td>
                            <td class="p-3 border">
                                @if(auth()->user()->role === 'admin')
                                    {{ $a->user->name }} (Pasien)
                                @else
                                    {{ $a->dokter->name }} (Dokter)
                                @endif
                            </td>
                            <td class="p-3 border">{{ $a->tanggal_daftar }}</td>
                            <td class="p-3 border">
                                <span class="px-2 py-1 rounded text-xs {{ $a->status == 'menunggu' ? 'bg-yellow-200' : 'bg-green-200' }}">
                                    {{ strtoupper($a->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="p-3 text-center">Data kosong.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>