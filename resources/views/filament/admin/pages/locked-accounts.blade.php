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
                    <div style="display: flex; align-items: center; gap: 12px;">
                        @if($locked->avatar_url)
                            <img src="{{ $locked->avatar_url }}" alt="{{ $locked->name }}" class="kopdes-avatar-sm">
                        @else
                            <span class="kopdes-avatar-sm kopdes-avatar-initials">{{ $locked->initials }}</span>
                        @endif
                        <div>
                            <p class="kopdes-list-title kopdes-locked-name">
                                {{ $locked->name }}
                                <span class="kopdes-locked-email">({{ $locked->email }})</span>
                            </p>
                            <p class="kopdes-list-meta kopdes-locked-meta">
                                Gagal login: {{ $locked->failed_login_count }}x —
                                Terkunci sejak: {{ $locked->locked_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                            </p>
                        </div>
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
                            class="kopdes-btn kopdes-btn-primary"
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
                                <td class="kopdes-td-mono">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                                <td class="kopdes-td-strong">{{ $log->event }}</td>
                                <td>{{ $log->user?->email ?? ($log->metadata['email'] ?? '-') }}</td>
                                <td>{{ $log->actor?->name ?? ($log->metadata['source'] ?? 'Sistem') }}</td>
                                <td class="kopdes-td-muted">{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="kopdes-td-empty">Belum ada catatan audit log.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-filament-panels::page>
