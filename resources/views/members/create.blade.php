<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <h2 class="text-2xl font-semibold mb-6 text-gray-800">Tambah Member Baru</h2>
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('members.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama *</label>
                        <input type="text" name="name" id="name" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                               placeholder="Masukkan Nama Lengkap" required>
                    </div>

                    <div class="mb-4">
                        <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-1">No HP *</label>
                        <input type="text" name="no_hp" id="no_hp" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                               placeholder="Contoh: 08123456789" required>
                    </div>

                    <div class="mb-4">
                        <label for="jenis_paket" class="block text-sm font-medium text-gray-700 mb-1">Jenis Paket *</label>
                        <select name="jenis_paket" id="jenis_paket" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            <option value="">-- Pilih Paket Gym --</option>
                            
                            {{-- Memulai looping data paket secara dinamis --}}
                            @foreach($packages as $package)
                                <option value="{{ $package->name }}">
                                    {{ $package->name }} - Rp{{ number_format($package->price, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-6">
                        <label for="tanggal_gabung" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Gabung *</label>
                        <input type="date" name="tanggal_gabung" id="tanggal_gabung" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                               value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow transition duration-200">
                            SIMPAN DATA SEKARANG
                        </button>
                        <a href="{{ route('members.index') }}" class="text-gray-600 hover:text-gray-900 transition duration-200 underline">
                            Batal
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>