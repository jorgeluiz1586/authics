@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#98b5fb]/50 focus:border-transparent transition bg-gray-50/50 shadow-sm']) }}>
