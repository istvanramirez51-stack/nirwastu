@props(['href' => '#', 'icon' => 'circle', 'active' => false, 'soon' => false])

<a href="{{ $soon ? '#' : $href }}"
   @if ($soon) aria-disabled="true" title="Segera hadir" @endif
   {{ $attributes->class([
       'flex items-center gap-3 rounded-md px-3 py-2.5 text-sm transition-colors duration-150',
       'bg-white/10 font-medium text-white' => $active,
       'text-white/70 hover:bg-white/5 hover:text-white' => ! $active && ! $soon,
       'cursor-not-allowed text-white/30' => $soon,
   ]) }}>
    <i data-lucide="{{ $icon }}" class="size-4"></i>
    <span>{{ $slot }}</span>
</a>