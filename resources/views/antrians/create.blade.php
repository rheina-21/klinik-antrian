<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pendaftaran Antrian Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                
                <form method="POST" action="{{ route('antrians.store') }}">
                    @csrf

                    <div class="mb-4">
                        <x-input-label for="dokter_id" :value="__('Pilih Dokter')" />
                        <select name="dokter_id" id="dokter_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                            <option value="">-- Pilih Dokter --</option>
                            @foreach($dokters as $dokter)
                                <option value="{{ $dokter->id }}" {{ old('dokter_id') == $dokter->id ? 'selected' : '' }}>
                                    {{ $dokter->name }} - {{ $dokter->poli->name ?? 'Poli' }} 
                                    ({{ $dokter->schedule_day }}: {{ $dokter->start_time }}-{{ $dokter->end_time }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('dokter_id')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="tanggal_kunjungan" :value="__('Tanggal Kunjungan')" />
                        <x-text-input id="tanggal_kunjungan" class="block mt-1 w-full" type="date" name="tanggal_kunjungan" :value="old('tanggal_kunjungan')" min="{{ date('Y-m-d') }}" required />
                        <p class="text-xs text-gray-500 mt-1">Pilih tanggal mulai hari ini atau setelahnya</p>
                        <x-input-error :messages="$errors->get('tanggal_kunjungan')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="keluhan" :value="__('Keluhan (minimal 10 karakter)')" />
                        <textarea id="keluhan" name="keluhan" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required minlength="10">{{ old('keluhan') }}</textarea>
                        <div class="flex justify-between mt-1">
                            <span class="text-xs text-gray-500" id="char-count">0/10 karakter</span>
                            <x-input-error :messages="$errors->get('keluhan')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900 underline mr-4">
                            {{ __('Batal') }}
                        </a>
                        <x-primary-button>
                            {{ __('Daftar Antrian') }}
                        </x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        // Hitung karakter keluhan
        document.getElementById('keluhan').addEventListener('input', function() {
            const count = this.value.length;
            const label = document.getElementById('char-count');
            label.textContent = count + '/10 karakter';
            
            if (count < 10) {
                label.classList.add('text-red-500');
                label.classList.remove('text-green-500');
            } else {
                label.classList.add('text-green-500');
                label.classList.remove('text-red-500');
            }
        });
    </script>
</x-app-layout>