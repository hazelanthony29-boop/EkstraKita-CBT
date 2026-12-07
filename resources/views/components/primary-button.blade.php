<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#111827] border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#1F2937] focus:bg-[#1F2937] active:bg-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#3B82F6] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
