@props(['name', 'label', 'type' => 'text', 'options' => null, 'emptyLabel' => '', 'required' => false, 'wide' => false, 'selected' => null])
@php
    $feedback = ($errors ?? new \Illuminate\Support\ViewErrorBag)->getBag('quote');
    $invalid = $feedback->has($name);
    $help = trim($attributes->get('aria-describedby', '').($invalid ? ' quote-error-'.$name : ''));
    $inputAttributes = $attributes->except('aria-describedby')->merge(['name' => $name, 'id' => 'quote-'.$name, 'required' => $required,
        'aria-invalid' => $invalid ? 'true' : null, 'aria-describedby' => $help ?: null]);
@endphp
<label @class(['full' => $wide]) for="quote-{{ $name }}">
    <span>{{ $label }} @if($required)<span class="quote-required" aria-hidden="true">*</span>@endif</span>
    @if($options !== null)
        <select {{ $inputAttributes }}>
            <option value="">{{ $emptyLabel }}</option>
            @foreach($options as $value => $option)
                <option value="{{ $value }}" @selected((string) old($name, $selected) === (string) $value)>{{ $option }}</option>
            @endforeach
        </select>
    @elseif($type === 'textarea')
        <textarea {{ $inputAttributes }}>{{ old($name) }}</textarea>
    @else
        <input type="{{ $type }}" {{ $inputAttributes }} value="{{ old($name) }}">
    @endif
    @if($invalid)<span id="quote-error-{{ $name }}" class="quote-error">{{ $feedback->first($name) }}</span>@endif
</label>
