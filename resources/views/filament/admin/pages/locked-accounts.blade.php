<x-filament-panels::page>
    <div class="kopdes-stack">
        <section class="kopdes-card">
            <div class="kopdes-card-header">
                <h2 class="kopdes-card-title">Daftar Akun Terkunci (3x Gagal Login)</h2>
                <p class="kopdes-card-desc">
                    Buka kunci akun pengguna agar dapat masuk kembali. Opsional: isi kata sandi baru untuk sekaligus mereset password pengguna.
                </p>
            </div>

            @forelse($lockedUsers as $locked)
                <div class="kopdes-locked-row">
                    <div>
                        <p class="kopdes-list-title" style="font-size: 15px;">
                            {{ $locked->name }}
                            <span style="font-weight: 500; font-size: 13px; color: #71717a;">({{ $locked->email }})</span>
                        </p>
                        <p class="kopdes-list-meta" style="color: #b91c1c;">
                            Gagal login: {{ $locked->failed_login_count }}x &middot;
                            Terkunci sejak: {{ $locked->locked_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                        </p>
                    </div>

                    <div class="kopdes-locked-actions">
                        <input
                            type="text"
                            wire:model="newPasswords.{{ $locked->id }}"
                            placeholder="Password baru (opsional, min 8 kar.)"
                            class="kopdes-input"
                        >
                        <button
                            type="button"
                            wire:click="unlockUser({{ $locked->id }})"
                            class="kopdes-btn kopdes-btn-emerald"
                        >
                            Buka Kunci
                        </button>
                    </div>
                </div>
            @empty
                <div class="kopdes-alert kopdes-alert-success">
                    Tidak ada akun yang sedang terkunci saat ini.
                </div>
            @endforelse
        </section>

        <section class="kopdes-card">
            <div class="kopdes-card-header">
                <h2 class="kopdes-card-title">Riwayat Audit Log Autentikasi (30 Terbaru)</h2>
                <p class="kopdes-card-desc">Catatan kejadian login gagal, penguncian akun, pembukaan kunci, dan reset kata sandi.</p>
            </div>

            <div class="kopdes-table-wrap">
                <table class="kopdes-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Kejadian</th>
                            <th>Akun</th>
                            <th>Pelaku / Admin</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($auditLogs as $log)
                            <tr>
                                <td style="white-space: nowrap; font-size: 12px;">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                                <td style="font-weight: 700;">{{ $log->event }}</td>
                                <td>{{ $log->user?->email ?? ($log->metadata['email'] ?? '-') }}</td>
                                <td>{{ $log->actor?->name ?? ($log->metadata['source'] ?? 'Sistem') }}</td>
                                <td style="font-size: 12px; color: #71717a;">{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; color: #71717a; padding: 20px;">Belum ada catatan audit log.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-filament-panels::page>
