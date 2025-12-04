@props(['active' => false])

<a class="{{ $active 
        ? 'rounded-md bg-white text-black' 
        : 'text-black hover:bg-white/5 hover:text-gray-700' }}
    px-3 py-2 text-sm font-medium"
    aria-current="{{ $active ? 'page' : false }}" 
    {{ $attributes }}>
    {{ $slot }}
</a>
