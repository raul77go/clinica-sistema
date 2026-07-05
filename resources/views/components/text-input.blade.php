@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-clinic-blue focus:ring-clinic-blue rounded-lg shadow-sm text-sm w-full']) }}>