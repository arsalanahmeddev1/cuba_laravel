<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-card border border-border rounded-sm font-sans font-semibold text-xs text-foreground uppercase tracking-[0.14em] shadow-none hover:bg-muted focus:outline-none focus:ring-2 focus:ring-navy focus:ring-offset-2 focus:ring-offset-background disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
