<!-- Props span kanggo ngatur lébar dina grid -->
@props(['span' => 'col-span-1', 'row' => 'row-span-1'])

<div {{ $attributes->merge(['class' => "bg-ba-white rounded-3xl p-6 shadow-[0_4px_20px_-4px_rgba(0,174,239,0.1)] border border-gray-50 {$span} {$row} transition-transform hover:-translate-y-1 duration-300"]) }}>
    {{ $slot }}
</div>