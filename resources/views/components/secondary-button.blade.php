@props(['width' => 'w-44'])
<button {{ $attributes->merge(['type' => 'button', 'class' =>"h-14 $width rounded bg-[#003755] px-6 text-base text-white transition-colors hover:bg-[#002133] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[#0f3556]"]) }}>
    {{ $slot }}
</button>

