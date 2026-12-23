<x-layouts.app title="Masuk">
    <div class="max-w-md mx-auto px-4 pt-32 pb-20">
        <div class="bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-7 sm:p-9" style="box-shadow: var(--he-shadow-soft);">
            <p class="he-eyebrow text-[#2F5D3A] mb-2">Selamat Datang Kembali</p>
            <h1 class="font-display text-3xl font-medium text-[#1B1A17] mb-1.5">Masuk ke Akun</h1>
            <p class="text-sm text-[#1B1A17]/65 mb-6">Belanja produk UMKM desa atau kelola toko Anda.</p>

            @if ($errors->any())
                <div class="mb-5 rounded-[10px] bg-[#B5532F]/10 border border-[#B5532F]/30 px-4 py-3 text-sm text-[#7A2E14] font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-[#1B1A17] mb-1.5">Alamat Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.18)] bg-[#F5EEDF]/45 px-3.5 py-2.5 text-sm text-[#1B1A17] focus:outline-none focus:ring-2 focus:ring-[#2F5D3A]"
                        placeholder="nama@contoh.com">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-[#1B1A17] mb-1.5">Kata Sandi</label>
                    <input id="password" name="password" type="password" required
                        class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,.18)] bg-[#F5EEDF]/45 px-3.5 py-2.5 text-sm text-[#1B1A17] focus:outline-none focus:ring-2 focus:ring-[#2F5D3A]"
                        placeholder="••••••••">
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-[#1B1A17]/75 min-h-[32px]">
                    <input type="checkbox" name="remember" class="rounded border-[rgba(27,26,23,.25)] accent-[#2F5D3A]">
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button type="submit" class="he-btn he-btn-forest w-full">
                    Masuk Sekarang
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-[#1B1A17]/65">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-[#2F5D3A] hover:underline">Daftar di sini</a>
            </p>
        </div>
    </div>
</x-layouts.app>
