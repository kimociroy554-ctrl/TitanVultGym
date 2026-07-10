<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Trainer') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                
                <form action="{{ route('trainers.update', $trainer->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-weight: bold; margin-bottom: 5px; color: #374151;">Nama Trainer</label>
                        <input type="text" name="name" value="{{ $trainer->name }}" required style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 5px;">
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-weight: bold; margin-bottom: 5px; color: #374151;">No HP</label>
                        <input type="text" name="no_hp" value="{{ $trainer->no_hp }}" required style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 5px;">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: bold; margin-bottom: 5px; color: #374151;">Spesialisasi</label>
                        <input type="text" name="specialty" value="{{ $trainer->specialty }}" required style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 5px;">
                    </div>

                    <div style="text-align: right;">
                        <a href="{{ route('trainers.index') }}" style="color: #6b7280; margin-right: 15px; text-decoration: none; font-weight: bold;">Batal</a>
                        <button type="submit" style="background-color: #2563eb; color: white; padding: 8px 20px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer;">
                            Perbarui Data
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>