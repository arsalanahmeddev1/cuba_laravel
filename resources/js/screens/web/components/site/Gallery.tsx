import { ChevronLeft, ChevronRight, X } from "lucide-react";
import { useCallback, useEffect, useRef, useState } from "react";
import { Button } from "@/components/ui/button";
import type { MediaPhoto } from "./Blocks";

export function PhotoGrid({ items, sequential = false }: { items: MediaPhoto[]; sequential?: boolean }) {
  const [idx, setIdx] = useState<number | null>(null);
  const trigger = useRef<HTMLButtonElement | null>(null);
  const closeButton = useRef<HTMLButtonElement | null>(null);
  const close = useCallback(() => setIdx(null), []);
  const step = useCallback((d: number) => setIdx((i) => (i === null ? i : (i + d + items.length) % items.length)), [items.length]);
  useEffect(() => {
    if (idx === null) return;
    closeButton.current?.focus();
    const on = (e: KeyboardEvent) => {
      if (e.key === "Escape") close(); if (e.key === "ArrowRight") step(1); if (e.key === "ArrowLeft") step(-1);
      if (e.key === "Tab") {
        const controls = closeButton.current?.parentElement?.querySelectorAll<HTMLButtonElement>("button");
        if (!controls?.length) return;
        const first = controls[0]; const last = controls[controls.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last?.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first?.focus(); }
      }
    };
    window.addEventListener("keydown", on);
    document.body.style.overflow = "hidden";
    return () => { window.removeEventListener("keydown", on); document.body.style.overflow = ""; trigger.current?.focus(); };
  }, [idx, close, step]);
  const current = idx === null ? undefined : items[idx];

  return (
    <>
      <ul className={sequential ? "grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3" : "columns-1 gap-4 sm:columns-2 lg:columns-3 [&>li]:mb-4"}>
        {items.map((ph, i) => (
          <li key={ph.src} className="break-inside-avoid">
            <Button variant="ghost" type="button" onClick={(event) => { trigger.current = event.currentTarget; setIdx(i); }} className="group relative block h-auto w-full overflow-hidden rounded-none bg-muted p-0 text-left hover:bg-muted" aria-label={`View larger: ${ph.alt}`}>
              <img src={ph.src} alt={ph.alt} width={ph.w} height={ph.h} loading="lazy" decoding="async" className="h-auto w-full" style={{ aspectRatio: `${ph.w}/${ph.h}` }} />
              <span className="pointer-events-none absolute inset-0 bg-ink/0 transition-colors duration-500 group-hover:bg-ink/25" />
            </Button>
            {sequential && <p className="mt-3 text-sm text-muted-foreground"><span className="mr-3 font-semibold text-accent">{String(i + 1).padStart(2, "0")}</span>{ph.alt}</p>}
          </li>
        ))}
      </ul>
      {current && (
        <div role="dialog" aria-modal="true" aria-label="Photo viewer" className="fixed inset-0 z-[90] flex items-center justify-center bg-ink/95 p-4 animate-in fade-in duration-300" onClick={close}>
          <img src={current.src} alt={current.alt} className="max-h-[82svh] max-w-full object-contain" onClick={(e) => e.stopPropagation()} />
          <p className="absolute inset-x-0 bottom-5 px-16 text-center text-sm text-ink-foreground/80">{current.alt}</p>
          <Button ref={closeButton} variant="ghost" type="button" aria-label="Close" onClick={close} className="absolute right-3 top-3 grid size-12 place-items-center text-ink-foreground"><X className="size-7" /></Button>
          {items.length > 1 && (
            <>
              <Button variant="ghost" type="button" aria-label="Previous photo" onClick={(e) => { e.stopPropagation(); step(-1); }} className="absolute left-1 top-1/2 grid size-12 -translate-y-1/2 place-items-center text-ink-foreground"><ChevronLeft className="size-8" /></Button>
              <Button variant="ghost" type="button" aria-label="Next photo" onClick={(e) => { e.stopPropagation(); step(1); }} className="absolute right-1 top-1/2 grid size-12 -translate-y-1/2 place-items-center text-ink-foreground"><ChevronRight className="size-8" /></Button>
            </>
          )}
        </div>
      )}
    </>
  );
}
