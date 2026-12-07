@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-200 focus:border-[#3B82F6] focus:ring-[#3B82F6] rounded-xl shadow-sm']) }}>
