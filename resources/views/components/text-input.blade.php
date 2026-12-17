@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border border-input bg-card px-3 py-2 text-foreground placeholder:text-muted-foreground focus:border-navy focus:ring-1 focus:ring-navy rounded-sm shadow-none']) }}>
