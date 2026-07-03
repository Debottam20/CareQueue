@props([
    'name' => 'phone',
    'id' => null,
    'value' => '',
    'required' => false,
])

@php
    $inputId = $id ?? $name;
@endphp

<input
    type="text"
    name="{{ $name }}"
    id="{{ $inputId }}"
    value="{{ old($name, $value) }}"
    inputmode="numeric"
    pattern="[0-9]{10}"
    maxlength="10"
    autocomplete="tel"
    @if($required) required minlength="10" @endif
    {{ $attributes->merge(['class' => 'phone-numeric-only border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm']) }}
/>
