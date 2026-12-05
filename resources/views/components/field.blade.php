@props(['label', 'name', 'type' => 'text', 'value' => null, 'required' => false, 'help' => null])
<div {{ $attributes->only('class') }}>
    <label for="f-{{ $name }}" class="field-label">{{ $label }}@if($required)<span class="text-red-500"> *</span>@endif</label>
    @if($slot->isNotEmpty())
        {{ $slot }}
    @elseif($type === 'textarea')
        <textarea id="f-{{ $name }}" name="{{ $name }}" class="input" @required($required) {{ $attributes->except('class') }}>{{ old($name, $value) }}</textarea>
    @else
        <input id="f-{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" class="input" @required($required) {{ $attributes->except('class') }}>
    @endif
    @if($help)<p class="field-help">{{ $help }}</p>@endif
    @error($name)<p class="field-error">{{ $message }}</p>@enderror
</div>
