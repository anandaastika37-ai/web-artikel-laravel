@props(['active' => false])
<li>
    <a {{ $attributes->merge([
            'class' => 'flex items-center gap-2 rounded-lg px-3.5 py-2 text-sm transition-colors duration-200 '
                . ($active ? 'bg-white/15 text-white' : 'text-blue-50 hover:bg-white/10 hover:text-white'),
        ]) }}>
        {{ $slot }}
    </a>
</li>
