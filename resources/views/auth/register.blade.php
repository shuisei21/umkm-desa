<x-layouts.app title="Daftar Akun">
    <div class="max-w-lg mx-auto px-4 pt-32 pb-20">
        <div class="bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-7 sm:p-9" style="box-shadow: var(--he-shadow-soft);" x-data="{ role: '{{ old('role', 'pembeli') }}' }">
            <p class="he-eyebrow text-[#2F5D3A] mb-2">Bergabung Bersama Kami</p>
            <h1 class="font-display text-3xl font-medium text-[#1B1A17] mb-1.5">Buat Akun Baru</h1>
            <p class="text-sm text-[#1B1A17]/65 mb-6">Pilih peran sebagai Pembeli atau Penjual UMKM Desa.</p>

            @if ($errors->any())
                <div class="mb-5 rounded-[10px] bg-[#B5532F]/10 border border-[#B5532F]/30 px-4 py-3 text-sm text-[#7A2E14] space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-[#1B1A17] mb-2">Daftar Sebagai</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer min-h-[44px] flex items-center justify-center rounded-[10px] border p-3 text-center text-sm font-semibold transition"
                            :class="role === 'pembeli' ? 'border-[#2F5D3A] bg-[#2F5D3A]/10 text-[#0E1F16]' : 'border-[rgba(27,26,23,.18)] text-[#1B1A17]/75'">
                            <input type="radio" name="role" value="pembeli" x-model="role" class="sr-only">
                            Pembeli
                        </label>
                        <label class="cursor-pointer min-h-[44px] flex items-center justify-center rounded-[10px] border p-3 text-center text-sm font-semibold transition"
                            :class="role === 'penjual' ? 'border-[#2F5D3A] bg-[#2F5D3A]/10 text-[#0E1F16]' : 'border-[rgba(27,26,23,.18)] text-[#1B1A17]/75'">
                            <input type="radio" name="role" value="penjual" x-model="role" class="sr-only">
                            Penjual UMKM
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#1B1A17] mb-1.5">Nama Lengkap</label>
                    <input name="name" type="text" value="{{ old('name') }}" required
                        class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.18)] bg-[#F5EEDF]/45 px-3.5 py-2.5 text-sm text-[#1B1A17]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-[#1B1A17] mb-1.5">Email</label>
                        <input name="email" type="email" value="{{ old('email') }}" required
                            class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.18)] bg-[#F5EEDF]/45 px-3.5 py-2.5 text-sm text-[#1B1A17]">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#1B1A17] mb-1.5">No. WhatsApp / HP</label>
                        <input name="phone" type="text" value="{{ old('phone') }}" required placeholder="0812xxxx"
                            class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.18)] bg-[#F5EEDF]/45 px-3.5 py-2.5 text-sm text-[#1B1A17]">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#1B1A17] mb-1.5">Alamat Lengkap</label>
                    <textarea name="address" rows="2" class="w-full rounded-[10px] border border-[rgba(27,26,23,.18)] bg-[#F5EEDF]/45 px-3.5 py-2 text-sm text-[#1B1A17]">{{ old('address') }}</textarea>
                </div>

                <div x-show="role === 'penjual'" x-cloak class="space-y-4 p-4 rounded-[12px] bg-[#F5EEDF] border border-[rgba(27,26,23,.12)]">
                    <p class="he-eyebrow text-[#2F5D3A]">Informasi Toko UMKM</p>
                    <div>
                        <label class="block text-sm font-medium text-[#1B1A17] mb-1.5">Nama Toko UMKM</label>
                        <input name="shop_name" type="text" value="{{ old('shop_name') }}"
                            class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.18)] px-3.5 py-2.5 text-sm bg-[#FBF7EE]"
                            placeholder="Contoh: Dapur Keripik Bu Sari">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#1B1A17] mb-1.5">Nama Desa / Dusun</label>
                        <input name="village_name" type="text" value="{{ old('village_name') }}"
                            class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.18)] px-3.5 py-2.5 text-sm bg-[#FBF7EE]"
                            placeholder="Contoh: Desa Sukamaju">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-[#1B1A17] mb-1.5">Kata Sandi</label>
                        <input name="password" type="password" required
                            class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.18)] bg-[#F5EEDF]/45 px-3.5 py-2.5 text-sm text-[#1B1A17]">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#1B1A17] mb-1.5">Ulangi Kata Sandi</label>
                        <input name="password_confirmation" type="password" required
                            class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.18)] bg-[#F5EEDF]/45 px-3.5 py-2.5 text-sm text-[#1B1A17]">
                    </div>
                </div>

                <button type="submit" class="he-btn he-btn-forest w-full">
                    Daftar Sekarang
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-[#1B1A17]/65">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-[#2F5D3A] hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</x-layouts.app>
