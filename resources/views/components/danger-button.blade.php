<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-destructive border border-transparent rounded-sm font-sans font-semibold text-xs text-destructive-foreground uppercase tracking-[0.14em] hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-destructive focus:ring-offset-2 focus:ring-offset-background transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
