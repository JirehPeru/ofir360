@props(['producto', 'size' => 'md'])
@php
    $cat = $producto->categoria ?? null;
    $color = ($cat && preg_match('/^#[0-9a-fA-F]{6}$/', (string) $cat->color)) ? $cat->color : '#64748b';
    $icono = ($cat && $cat->icono) ? $cat->icono : 'cube';
    $sizes = ['sm' => 'pimg-sm', 'md' => 'pimg-md', 'lg' => 'pimg-lg', 'xl' => 'pimg-xl', 'fill' => 'pimg-fill'];
@endphp
<div {{ $attributes->merge(['class' => 'pimg ' . ($sizes[$size] ?? 'pimg-md')]) }} style="--tint: {{ $color }}1a; --tone: {{ $color }};">
    @if($producto->imagen)
        <img src="{{ $producto->imagen_url }}" alt="{{ $producto->nombre }}" loading="lazy">
    @else
        <span class="ph" role="img" aria-label="Sin foto"><i class="fas fa-{{ $icono }}"></i></span>
    @endif
</div>
