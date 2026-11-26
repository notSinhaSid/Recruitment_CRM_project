@props(['href', 'active' => false])

<a href="{{ $href }}"
   @class([
       'relative flex items-center gap-3 px-3 py-2.5 lg:py-2 rounded-lg text-sm font-medium transition-all duration-200',
       'bg-white/10 text-white shadow-[inset_3px_0_0_var(--color-amber)]' => $active,
       'text-white/70 hover:text-white hover:bg-white/5 hover:translate-x-0.5' => ! $active,
   ])>
    {{ $slot }}
</a>
