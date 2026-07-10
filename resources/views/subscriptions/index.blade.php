<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Langganan Member (Subscriptions)') }}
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
                    <a href="{{ route('subscriptions.create') }}" style="background-color: #16a34a; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; display: inline-block;">
                        + Tambah Langganan Baru
                    </a>
                </div>

                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 2px solid #dee2e6; color: #495057;">
                            <th style="padding: 12px; font-weight: bold;">NAMA MEMBER</th>
                            <th style="padding: 12px; font-weight: bold;">PAKET GYM</th>
                            <th style="padding: 12px; font-weight: bold;">TRAINER</th>
                            <th style="padding: 12px; font-weight: bold;">MULAI</th>
                            <th style="padding: 12px; font-weight: bold;">BERAKHIR</th>
                            <th style="padding: 12px; font-weight: bold; text-align: center;">STATUS</th>
                            <th style="padding: 12px; font-weight: bold; text-align: center;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($subscriptions as $sub)
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 12px; font-weight: bold;">{{ $sub->user->name ?? 'N/A' }}</td>
                                <td style="padding: 12px;">{{ $sub->package->name ?? 'N/A' }}</td>
                                <td style="padding: 12px; color: #6b7280;">{{ $sub->trainer->name ?? 'Tanpa Trainer' }}</td>
                                <td style="padding: 12px;">{{ \Carbon\Carbon::parse($sub->start_date)->format('d M Y') }}</td>
                                <td style="padding: 12px;">{{ \Carbon\Carbon::parse($sub->end_date)->format('d M Y') }}</td>
                                <td style="padding: 12px; text-align: center;">
                                    <span style="padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; background-color: {{ $sub->status == 'active' ? '#d1fae5' : '#fde8e8' }}; color: {{ $sub->status == 'active' ? '#065f46' : '#9b1c1c' }};">
                                        {{ strtoupper($sub->status) }}
                                    </span>
                                </td>
                                <td style="padding: 12px; text-align: center;">
                                    <form action="{{ route('subscriptions.destroy', $sub->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus data langganan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="color: #dc2626; background: none; border: none; cursor: pointer; font-weight: bold;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding: 30px; text-align: center; color: #6b7280; font-style: italic;">Belum ada data langganan member.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>