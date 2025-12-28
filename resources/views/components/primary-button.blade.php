<button {{ $attributes->merge(['type' => 'submit', 'class' => 'cursor-pointer inline-flex items-center justify-center px-4 py-3 bg-amber-400 border border-transparent rounded-full font-bold text-base text-teal-900 uppercase tracking-widest hover:bg-amber-500 focus:bg-amber-500 active:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 transition ease-in-out duration-150 transform hover:-translate-y-0.5 shadow-md hover:shadow-lg']) }}>
    {{ $slot }}
</button>
