<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2.5 bg-clinic-blue border border-transparent rounded-lg font-semibold text-sm text-white tracking-wide hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-clinic-blue focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>