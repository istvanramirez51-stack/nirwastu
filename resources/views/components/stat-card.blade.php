@props(['label', 'value', 'icon' => 'users'])

<div class="rounded-xl border border-line bg-white p-5">
    <div class="flex items-center justify-between">
        <p class="text-sm text-muted">{{ $label }}</p>
        <i data-lucide="{{ $icon }}" class="size-4 text-slate-blue"></i>
    </div>
    <p class="mt-3 font-mono text-3xl font-semibold text-navy">{{ $value }}</p>
</div>