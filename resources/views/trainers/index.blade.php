<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Trainer') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div style="background-color: #d1fae5; color: #065f46; padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: bold;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 shadow sm:rounded-lg">
                
                <div style="margin-bottom: 20px; text-align: right;">
                    <a href="{{ route('trainers.create') }}" 
                       style="background-color: #16a34a; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; display: inline-block;">
                        + Tambah Trainer
                    </a>
                </div>

                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 2px solid #dee2e6; color: #495057;">
                            <th style="padding: 12px; font-weight: bold;">NAMA TRAINER</th>
                            <th style="padding: 12px; font-weight: bold;">NO HP</th>
                            <th style="padding: 12px; font-weight: bold;">SPESIALISASI</th>
                            <th style="padding: 12px; font-weight: bold; text-align: center;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($trainers as $trainer)
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 12px;">{{ $trainer->name }}</td>
                                <td style="padding: 12px;">{{ $trainer->no_hp }}</td>
                                <td style="padding: 12px;">{{ $trainer->specialty }}</td> <td style="padding: 12px; text-align: center;">
                                    
                                    <a href="{{ route('trainers.edit', $trainer->id) }}" 
                                       style="color: #2563eb; margin-right: 15px; text-decoration: none; font-weight: bold;">
                                        Edit
                                    </a>

                                    <form action="{{ route('trainers.destroy', $trainer->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus trainer ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="color: #dc2626; background: none; border: none; cursor: pointer; font-weight: bold; padding: 0;">
                                            Hapus
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="padding: 30px; text-align: center; color: #6b7280; font-style: italic;">
                                    Belum ada data trainer. Yuk tambah data baru!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>