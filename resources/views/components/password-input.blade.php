@props(['disabled' => false])

<div x-data="{ show: false }" class="relative mt-1">
    <input
        @disabled($disabled)
        type="password"
        x-bind:type="show ? 'text' : 'password'"
        {{ $attributes->class([
            'block w-full border border-input bg-card px-3 py-2 pe-11 text-foreground placeholder:text-muted-foreground focus:border-navy focus:ring-1 focus:ring-navy rounded-sm shadow-none',
        ]) }}
    >

    <button
        type="button"
        class="absolute inset-y-0 end-0 flex items-center pe-3 text-muted-foreground hover:text-foreground focus:outline-none"
        @click="show = !show"
        :aria-label="show ? 'Hide password' : 'Show password'"
        tabindex="-1"
    >
        <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
            <circle cx="12" cy="12" r="3" />
        </svg>
        <svg x-cloak x-show="show" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
            <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
            <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-4.86" />
            <path d="m2 2 20 20" />
        </svg>
    </button>
</div>
