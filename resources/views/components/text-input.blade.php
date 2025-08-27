@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-[var(--primary)] focus:ring-[var(--primary)] rounded-md shadow-sm']) }}>
