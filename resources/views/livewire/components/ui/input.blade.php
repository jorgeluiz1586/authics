@props(['disabled' => false, 'icon' => ''])
<div class="relative">
    @if($icon)
    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
        {!! $icon !!}
    </div>
    @endif
    <input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'block w-full ' . ($icon ? 'pl-10 ' : 'px-4 ') . 'pr-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#98b5fb]/50 focus:border-transparent transition bg-gray-50/50']) !!}>
</div>
