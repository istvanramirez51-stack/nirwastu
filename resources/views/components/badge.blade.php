@props(['type' => 'neutral'])

<span {{ $attributes->class([
    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
    'bg-success/10 text-success' => $type === 'success',
    'bg-warning/10 text-warning' => $type === 'warning',
    'bg-danger/10 text-danger' => $type === 'danger',
    'bg-ice text-slate-blue' => $type === 'neutral',
]) }}>{{ $slot }}</span>