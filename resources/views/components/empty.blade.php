@props(['icon' => 'box', 'title' => 'Sin resultados', 'text' => null])
<div {{ $attributes->merge(['class' => 'empty']) }}>
    <div class="ico"><i class="fas fa-{{ $icon }}"></i></div>
    <h4>{{ $title }}</h4>
    @if($text)<p class="text-sm mt-1 max-w-sm">{{ $text }}</p>@endif
    {{ $slot }}
</div>
