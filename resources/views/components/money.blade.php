@props(['value'])
<span {{ $attributes->class(['font-mono']) }}>Rp {{ number_format($value, 0, ',', '.') }}</span>