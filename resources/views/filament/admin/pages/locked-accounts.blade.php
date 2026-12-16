<x-filament-panels::page>
    <div class="space-y-6">
        <section class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 space-y-4">
            <div>
                <h2 class="text-lg font-bold">Daftar Akun Terkunci (3x Gagal Login)</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Buka kunci akun pengguna agar dapat masuk kembali. Opsional: isi kata sandi baru untuk sekaligus mereset password pengguna.
                </p>
            </div>

            @forelse($lockedUsers as $locked)
                <div class="p-4 rounded-xl border border-red-200 bg-red-50/50 dark:bg-gray-800 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="text-sm space-y-0.5">
                        <p class="font-bold text-base">{{ $locked->name }} <span class="text-xs font-normal text-gray-500">({{ $locked->email }})</span></p>
                        <p class="text-xs text-red-700">
                            Gagal login: {{ $locked->failed_login_count }}x &middot;
                            Terkunci sejak: {{ $locked->locked_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <input
                            type="text"
                            wire:model="newPasswords.{{ $locked->id }}"
                            placeholder="Password baru (opsional, min 8 kar.)"
                            class="rounded-lg border-gray-300 dark:bg-gray-900 text-sm px-3 py-2 w-64"
                        >
                        <button
                            type="button"
                            wire:click="unlockUser({{ $locked->id }})"
                            class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm"
                        >
                            Buka Kunci
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-6 rounded-xl bg-emerald-50 text-emerald-900 text-sm font-semibold">
                    Tidak ada akun yang sedang terkunci saat ini.
                </div>
            @endforelse
        </section>

        <section class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 space-y-4">
            <h2 class="text-lg font-bold">Riwayat Audit Log Autentikasi (30 Terbaru)</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase border-b text-gray-500">
                        <tr>
                            <th class="py-2 pr-4">Waktu</th>
                            <th class="py-2 pr-4">Kejadian</th>
                            <th class="py-2 pr-4">Akun</th>
                            <th class="py-2 pr-4">Pelaku / Admin</th>
                            <th class="py-2">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($auditLogs as $log)
                            <tr>
                                <td class="py-2 pr-4 whitespace-nowrap text-xs">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                                <td class="py-2 pr-4 font-semibold">{{ $log->event }}</td>
                                <td class="py-2 pr-4">{{ $log->user?->email ?? ($log->metadata['email'] ?? '-') }}</td>
                                <td class="py-2 pr-4">{{ $log->actor?->name ?? ($log->metadata['source'] ?? 'Sistem') }}</td>
                                <td class="py-2 text-xs text-gray-500">{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-gray-500">Belum ada catatan audit log.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-filament-panels::page>
