<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Member') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                
                <div style="margin-bottom: 20px; text-align: right;">
                    <a href="{{ route('members.create') }}" 
                       style="background-color: #16a34a; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; display: inline-block;">
                        + Tambah Member
                    </a>
                </div>

                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 1px solid #ddd;">
                            <th style="padding: 10px;">NAMA</th>
                            <th style="padding: 10px;">NO HP</th>
                            <th style="padding: 10px;">JENIS PAKET</th>
                            <th style="padding: 10px;">TANGGAL GABUNG</th>
                            <th style="padding: 10px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($members as $member)
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 10px;">{{ $member->name }}</td>
                                <td style="padding: 10px;">{{ $member->no_hp ?? '-' }}</td>
                                
                                <td style="padding: 10px;">{{ $member->jenis_paket ?? 'Belum Pilih Paket' }}</td>
                                
                                <td style="padding: 10px;">
                                    {{ $member->created_at ? $member->created_at->format('d M Y') : '-' }}
                                </td>
                                
                                <td style="padding: 10px;">
                                    
                                    <a href="{{ route('members.edit', $member->id) }}" 
                                       style="color: blue; margin-right: 15px; text-decoration: underline; font-weight: 500;">
                                         Edit
                                    </a>

                                    <form action="{{ route('members.destroy', $member->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin mau hapus member ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="color: red; background: none; border: none; cursor: pointer; text-decoration: underline; font-weight: 500; padding: 0;">
                                            Hapus
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding: 20px; text-align: center; color: #666;">
                                    Belum ada member, silakan tambah data!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>