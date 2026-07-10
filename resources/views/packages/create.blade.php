<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Paket Gym Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                
                @if ($errors->any())
                    <div style="background-color: #fde8e8; color: #9b1c1c; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('packages.store') }}" method="POST">
                    @csrf

                    <div style="margin-bottom: 15px;">
                        <label for="name" style="display: block; font-weight: bold; margin-bottom: 5px;">Nama Paket:</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" required placeholder="Contoh: Couple">
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label for="price" style="display: block; font-weight: bold; margin-bottom: 5px;">Harga (Rupiah):</label>
                        <input type="number" name="price" id="price" value="{{ old('price') }}" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" required placeholder="Contoh: 500000">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label for="duration_days" style="display: block; font-weight: bold; margin-bottom: 5px;">Durasi (Hari):</label>
                        <input type="number" name="duration_days" id="duration_days" value="{{ old('duration_days') }}" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" required placeholder="Contoh: 30">
                    </div>

                    <div style="text-align: right;">
                        <a href="{{ route('packages.index') }}" style="background-color: #6b7280; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; margin-right: 10px; display: inline-block;">Batal</a>
                        <button type="submit" style="background-color: #2563eb; color: white; padding: 10px 20px; border-radius: 5px; border: none; font-weight: bold; cursor: pointer;">Simpan Paket</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>