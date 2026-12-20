@props(['type' => 'info'])

<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
     x-transition.duration.200ms role="status"
     {{ $attributes->class([
         'mb-6 flex items-start justify-between gap-4 rounded-lg border px-4 py-3 text-sm',
         'border-success/30 bg-success/10 text-success' => $type === 'success',
         'border-danger/30 bg-danger/10 text-danger' => $type === 'danger',
         'border-warning/30 bg-warning/10 text-warning' => $type === 'warning',
         'border-info/30 bg-info/10 text-info' => $type === 'info',
     ]) }}>
    <div>{{ $slot }}</div>
    <button type="button" @click="show = false" aria-label="Tutup">
        <i data-lucide="x" class="size-4"></i>
    </button>
</div>