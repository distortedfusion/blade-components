@php
use Illuminate\View\ComponentAttributeBag;
@endphp
<div data-slot="avatar-stack" {{ (new ComponentAttributeBag)->class([
    'flex flex-row-reverse items-center',

    '[&>[data-slot=avatar]:not(:first-child):is([data-size=lg])]:-mr-4.5',
    '[&>[data-slot=avatar]:not(:first-child):is([data-size=default])]:-mr-4',
    '[&>[data-slot=avatar]:not(:first-child):is([data-size=sm])]:-mr-3.5',
    '[&>[data-slot=avatar]:not(:first-child):is([data-size=xs])]:-mr-2.5',
    '[&>[data-slot=avatar]:not(:first-child):is([data-size=xxs])]:-mr-1.5',
]) }}>
    {{ $slot }}
</div>
