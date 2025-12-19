<button {{ $attributes->merge(['type' => 'submit', 'class' => 'w-full sm:w-40 px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition duration-200']) }}>
    {{ $slot }}
</button>