<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ Auth::user()->role === 'admin' ? 'Input Pendaftaran Member (Admin)' : 'Pilih Paket Membership' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" style="padding: 30px; border: 1px solid #e5e7eb;">
                
                <div style="margin-bottom: 25px; border-bottom: 2px solid #f3f4f6; padding-bottom: 15px;">
                    <h3 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 5px;">
                        {{ Auth::user()->role === 'admin' ? 'Registrasi Gym Offline 📝' : 'Mulai Latihan Sekarang! 🏋️‍♂️' }}
                    </h3>
                    <p style="color: #6b7280; font-size: 14px;">
                        {{ Auth::user()->role === 'admin' ? 'Pilih member dan paket yang ingin diaktifkan melalui sistem kasir.' : 'Silakan pilih paket gym dan personal trainer yang sesuai dengan kebutuhan fitness kamu.' }}
                    </p>
                </div>

                <form action="{{ route('subscriptions.store') }}" method="POST">
                    @csrf

                    @if (Auth::user()->role === 'admin')
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; font-weight: bold; color: #374151; margin-bottom: 8px; font-size: 14px;">
                                Pilih Akun Member <span style="color: #dc2626;">*</span>
                            </label>
                            <select name="user_id" id="user_id_select" required 
                                    style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; color: #1f2937; background-color: #fff;">
                                <option value="">-- Pilih Member Gym --</option>
                                @foreach (\App\Models\User::where('role', 'member')->get() as $member)
                                    <option value="{{ $member->id }}" {{ old('user_id') == $member->id ? 'selected' : '' }}>
                                        {{ $member->name }} (ID: #00{{ $member->id }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <span style="color: #dc2626; font-size: 13px; margin-top: 5px; display: block;">{{ $message }}</span>
                            @enderror
                        </div>
                    @endif

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: bold; color: #374151; margin-bottom: 8px; font-size: 14px;">
                            Pilih Paket Membership <span style="color: #dc2626;">*</span>
                        </label>
                        <select name="package_id" required 
                                style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; color: #1f2937; background-color: #fff;">
                            <option value="">-- Pilih Paket --</option>
                            @foreach ($packages as $package)
                                <option value="{{ $package->id }}" {{ old('package_id') == $package->id ? 'selected' : '' }}>
                                    {{ $package->name }} - Rp{{ number_format($package->price, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('package_id')
                            <span style="color: #dc2626; font-size: 13px; margin-top: 5px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="margin-bottom: 25px;">
                        <label style="display: block; font-weight: bold; color: #374151; margin-bottom: 8px; font-size: 14px;">
                            Pilih Personal Trainer <span style="color: #6b7280; font-weight: normal;">(Opsional)</span>
                        </label>
                        <select name="trainer_id" 
                                style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; color: #1f2937; background-color: #fff;">
                            <option value="Latihan Mandiri">Latihan Mandiri (Tanpa Trainer)</option>
                            @foreach ($trainers as $trainer)
                                <option value="{{ $trainer->id }}" {{ old('trainer_id') == $trainer->id ? 'selected' : '' }}>
                                    {{ $trainer->name }} (Spesialis: {{ $trainer->specialty ?? 'Gym Expert' }})
                                </option>
                            @endforeach
                        </select>
                        @error('trainer_id')
                            <span style="color: #dc2626; font-size: 13px; margin-top: 5px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: bold; color: #374151; margin-bottom: 8px; font-size: 14px;">
                            Nomor HP / WhatsApp Member <span style="color: #dc2626;">*</span>
                        </label>
                        <input type="text" name="no_hp" id="no_hp_input" required 
                               placeholder="Contoh: 081234567890"
                               value="{{ old('no_hp', Auth::user()->role === 'member' ? Auth::user()->no_hp : '') }}"
                               style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; color: #1f2937; background-color: #fff;">
                        @error('no_hp')
                            <span style="color: #dc2626; font-size: 13px; margin-top: 5px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 30px; border-top: 1px solid #f3f4f6; padding-top: 20px;">
                        
                        <a href="{{ route('dashboard') }}" 
                           style="display: inline-block; padding: 10px 20px; background-color: #f3f4f6; color: #374151; font-weight: bold; border-radius: 6px; text-decoration: none; border: 1px solid #d1d5db; font-size: 14px; transition: background 0.1s;">
                            Batal
                        </a>

                        <button type="submit" 
                                style="padding: 10px 25px; background-color: #2563eb; color: white; font-weight: bold; border-radius: 6px; border: none; cursor: pointer; font-size: 14px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: background 0.15s ease-in-out;"
                                onmouseover="this.style.backgroundColor='#1d4ed8'"
                                onmouseout="this.style.backgroundColor='#2563eb'">
                            {{ Auth::user()->role === 'admin' ? 'Daftarkan Member 📝' : 'Aktivasi Membership 🚀' }}
                        </button>

                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const userSelect = document.getElementById('user_id_select');
        const noHpInput = document.getElementById('no_hp_input');

        if (userSelect && noHpInput) {
            const memberPhoneMap = {
                @foreach (\App\Models\User::where('role', 'member')->get() as $member)
                    "{{ $member->id }}": "{{ $member->no_hp }}",
                @endforeach
            };

            userSelect.addEventListener('change', function () {
                const selectedUserId = this.value;
                if (selectedUserId && memberPhoneMap[selectedUserId]) {
                    noHpInput.value = memberPhoneMap[selectedUserId];
                } else {
                    noHpInput.value = '';
                }
            });
        }
    });
</script>