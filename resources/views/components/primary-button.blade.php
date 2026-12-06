<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => 'inline-flex items-center justify-center rounded-xl
    bg-primary px-5 py-3 text-sm font-semibold text-white
    transition duration-150 ease-in-out hover:bg-blue-900
    focus:outline-none focus:ring-2 focus:ring-primary
    focus:ring-offset-2 disabled:opacity-50'
]) }}>
    {{ $slot }}
</button>