@props(['active' => false])
<li class="py-2 px-3 {{ $active ? 'bg-blue-900' : 'hover:bg-blue-900 ' }} transition-all duration-200 rounded-md">
    <a {{ $attributes }}>{{$slot}}</a>
</li>
