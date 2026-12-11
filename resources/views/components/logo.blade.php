@props(['size' => 'h-8 w-8'])

<img src="{{ asset('images/OMEGACORPLOGO.png') }}"
     alt="Logo de {{ config('app.name') }}"
     width="32" height="32"
     {{ $attributes->merge(['class' => $size . ' object-contain']) }}>