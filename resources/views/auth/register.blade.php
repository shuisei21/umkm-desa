<x-layouts.app title="Daftar Akun">
    <div class="max-w-lg mx-auto px-4 py-10">
        <div class="bg-white rounded-2xl border border-[#E5D3B8] shadow-sm p-6 sm:p-8" x-data="{ role: '{{ old('role', 'pembeli') }}' }">
            <h1 class="text-2xl font-extrabold text-[#3A2518] mb-1">Buat Akun Baru</h1>
            <p class="text-sm text-[#6F4E37] mb-6">Pilih peran sebagai Pembeli atau Penjual UMKM Desa.</p>

            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-[#533825] mb-2">Daftar Sebagai</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer rounded-xl border p-3 text-center text-sm font-bold transition"
                            :class="role === 'pembeli' ? 'border-[#2E6F40] bg-[#EFF7F1] text-[#1B4326]' : 'border-[#D3B68D] text-[#533825]'">
                            <input type="radio" name="role" value="pembeli" x-model="role" class="sr-only">
                            Pembeli
                        </label>
                        <label class="cursor-pointer rounded-xl border p-3 text-center text-sm font-bold transition"
                            :class="role === 'penjual' ? 'border-[#2E6F40] bg-[#EFF7F1] text-[#1B4326]' : 'border-[#D3B68D] text-[#533825]'">
                            <input type="radio" name="role" value="penjual" x-model="role" class="sr-only">
                            Penjual UMKM
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#533825] mb-1">Nama Lengkap</label>
                    <input name="name" type="text" value="{{ old('name') }}" required
                        class="w-full rounded-xl border border-[#D3B68D] px-3.5 py-2.5 text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-[#533825] mb-1">Email</label>
                        <input name="email" type="email" value="{{ old('email') }}" required
                            class="w-full rounded-xl border border-[#D3B68D] px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#533825] mb-1">No. WhatsApp / HP</label>
                        <input name="phone" type="text" value="{{ old('phone') }}" required placeholder="0812xxxx"
                            class="w-full rounded-xl border border-[#D3B68D] px-3.5 py-2.5 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#533825] mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="2" class="w-full rounded-xl border border-[#D3B68D] px-3.5 py-2 text-sm">{{ old('address') }}</textarea>
                </div>

                <div x-show="role === 'penjual'" class="space-y-4 p-4 rounded-xl bg-[#FAF6F0] border border-[#E5D3B8]">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#6F4E37]">Informasi Toko UMKM</p>
                    <div>
                        <label class="block text-sm font-semibold text-[#533825] mb-1">Nama Toko UMKM</label>
                        <input name="shop_name" type="text" value="{{ old('shop_name') }}"
                            class="w-full rounded-xl border border-[#D3B68D] px-3.5 py-2.5 text-sm bg-white"
                            placeholder="Contoh: Dapur Keripik Bu Sari">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#533825] mb-1">Nama Desa / Dusun</label>
                        <input name="village_name" type="text" value="{{ old('village_name') }}"
                            class="w-full rounded-xl border border-[#D3B68D] px-3.5 py-2.5 text-sm bg-white"
                            placeholder="Contoh: Desa Sukamaju">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-[#533825] mb-1">Kata Sandi</label>
                        <input name="password" type="password" required
                            class="w-full rounded-xl border border-[#D3B68D] px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#533825] mb-1">Ulangi Kata Sandi</label>
                        <input name="password_confirmation" type="password" required
                            class="w-full rounded-xl border border-[#D3B68D] px-3.5 py-2.5 text-sm">
                    </div>
                </div>

                <button type="submit"
                    class="w-full py-3 rounded-xl bg-[#2E6F40] hover:bg-[#235732] text-white font-bold text-sm transition shadow-sm">
                    Daftar Sekarang
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-[#6F4E37]">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-[#2E6F40] hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</x-layouts.app>
