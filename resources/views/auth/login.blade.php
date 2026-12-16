<x-layouts.app title="Masuk">
    <div class="max-w-md mx-auto px-4 py-12">
        <div class="bg-white rounded-2xl border border-[#E5D3B8] shadow-sm p-6 sm:p-8">
            <h1 class="text-2xl font-extrabold text-[#3A2518] mb-1">Masuk ke Akun</h1>
            <p class="text-sm text-[#6F4E37] mb-6">Belanja produk UMKM desa atau kelola toko Anda.</p>

            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold text-[#533825] mb-1">Alamat Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        class="w-full rounded-xl border border-[#D3B68D] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#2E6F40]"
                        placeholder="nama@contoh.com">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-[#533825] mb-1">Kata Sandi</label>
                    <input id="password" name="password" type="password" required
                        class="w-full rounded-xl border border-[#D3B68D] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#2E6F40]"
                        placeholder="••••••••">
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-[#533825]">
                    <input type="checkbox" name="remember" class="rounded border-[#D3B68D] text-[#2E6F40]">
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button type="submit"
                    class="w-full py-3 rounded-xl bg-[#2E6F40] hover:bg-[#235732] text-white font-bold text-sm transition shadow-sm">
                    Masuk Sekarang
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-[#6F4E37]">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-[#2E6F40] hover:underline">Daftar di sini</a>
            </p>
        </div>
    </div>
</x-layouts.app>
