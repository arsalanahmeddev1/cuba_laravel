<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-navy border border-transparent rounded-sm font-sans font-semibold text-xs text-navy-foreground uppercase tracking-[0.16em] hover:bg-ink focus:outline-none focus:ring-2 focus:ring-navy focus:ring-offset-2 focus:ring-offset-background transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
