@if (session('reset_url'))
    <div class="mb-6 rounded-lg border border-info/30 bg-info/10 px-4 py-3 text-sm text-info">
        Tautan reset password (sekali pakai, berlaku 30 menit). Salin dan kirim ke pengguna:
        <input readonly value="{{ session('reset_url') }}" onclick="this.select()"
               class="mt-2 w-full rounded border border-line bg-white px-2 py-1.5 font-mono text-xs text-ink">
    </div>
@endif