@php
use DistortedFusion\BladeComponents\BladeComponents;
@endphp
@props(['size' => 'default', 'indicatorIcon' => null])
<x-dynamic-component
    :component="BladeComponents::componentAliasWithPrefix('accordion.toggle')"
    :indicator-icon="$indicatorIcon"
    {{ $attributes }}>
    @if($indicator ?? false)
        <x-slot:indicator>
            {{ $indicator }}
        </x-slot:indicator>
    @endif
    <x-dynamic-component
        :component="BladeComponents::componentAliasWithPrefix('heading')"
        :heading-level="3"
        :size="$size">
        {{ $slot }}
    </x-dynamic-component>
</x-dynamic-component>
