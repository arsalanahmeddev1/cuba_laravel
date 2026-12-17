import { Link, usePage } from "@inertiajs/react";
import { ArrowRight } from "lucide-react";
import { useEffect, useRef, type ReactNode } from "react";
import { Lines, Reveal } from "./Reveal";

export type MediaPhoto = {
  src: string;
  w: number;
  h: number;
  alt: string;
  category?: string;
  original?: string;
};

type EstimateCta = {
  eyebrow?: string;
  title?: string[];
  text?: string;
  buttonLabel?: string;
  buttonUrl?: string;
};

export function CtaLink({
  children,
  variant = "dark",
  to,
}: {
  children?: ReactNode;
  variant?: "dark" | "light" | "outline";
  to?: string;
}) {
  const estimateCta = usePage<{ estimateCta?: EstimateCta }>().props.estimateCta;
  const href = to ?? estimateCta?.buttonUrl ?? "/contact";
  const label = children ?? estimateCta?.buttonLabel ?? "Request an Estimate";
  const v = {
    dark: "bg-primary text-primary-foreground hover:bg-accent",
    light: "bg-background text-foreground hover:bg-accent hover:text-accent-foreground",
    outline: "border border-current hover:bg-foreground hover:text-background",
  }[variant];
  return (
    <Link
      href={href}
      className={`group inline-flex items-center gap-3 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors duration-300 ${v}`}
    >
      {label}
      <ArrowRight className="size-4 transition-transform duration-300 group-hover:translate-x-1" />
    </Link>
  );
}

/** Full-bleed page hero with subtle parallax on larger screens. */
export function PageHero({
  eyebrow,
  lines,
  intro,
  photo,
  children,
  upper = false,
}: {
  eyebrow: string;
  lines: string[];
  intro: string;
  photo?: MediaPhoto;
  children?: ReactNode;
  upper?: boolean;
}) {
  const img = useRef<HTMLImageElement>(null);
  useEffect(() => {
    const el = img.current;
    if (!el || window.matchMedia("(prefers-reduced-motion: reduce)").matches || window.innerWidth < 768) return;
    let raf = 0;
    const on = () => {
      cancelAnimationFrame(raf);
      raf = requestAnimationFrame(() => {
        el.style.transform = `translate3d(0, ${Math.min(window.scrollY, 900) * 0.25}px, 0)`;
      });
    };
    window.addEventListener("scroll", on, { passive: true });
    return () => {
      window.removeEventListener("scroll", on);
      cancelAnimationFrame(raf);
    };
  }, []);
  if (!photo) {
    return (
      <section className="relative overflow-hidden bg-ink text-ink-foreground">
        <div className="mx-auto max-w-7xl px-5 pb-24 pt-24 sm:px-8 md:pb-32 md:pt-36">
          <Reveal as="p" className="eyebrow text-ink-foreground/60">
            {eyebrow}
          </Reveal>
          <Lines as="h1" lines={lines} className="mt-6 max-w-4xl text-5xl leading-[1.02] sm:text-6xl md:text-7xl" />
          <Reveal delay={300}>
            <p className="mt-8 max-w-xl text-base leading-relaxed text-ink-foreground/75 sm:text-lg">{intro}</p>
          </Reveal>
          {children && (
            <Reveal delay={450} className="mt-10 flex flex-wrap gap-3">
              {children}
            </Reveal>
          )}
        </div>
      </section>
    );
  }
  return (
    <section className={`relative isolate flex min-h-[78svh] overflow-hidden bg-ink text-ink-foreground ${upper ? "items-start" : "items-end"}`}>
      <div className="absolute inset-0 -z-10 overflow-hidden">
        <img
          ref={img}
          src={photo.src}
          alt={photo.alt}
          width={photo.w}
          height={photo.h}
          fetchPriority="high"
          className="hero-zoom h-[115%] w-full object-cover will-change-transform"
        />
      </div>
      <div
        className={`absolute inset-0 -z-10 ${upper ? "bg-linear-to-b from-ink/85 via-ink/50 to-ink/10" : "bg-linear-to-t from-ink via-ink/55 to-ink/10"}`}
      />
      <div className={`mx-auto w-full max-w-7xl px-5 pb-16 sm:px-8 md:pb-24 ${upper ? "pt-10 md:pt-14" : "pt-40"}`}>
        <Reveal as="p" className="eyebrow text-ink-foreground/75">
          {eyebrow}
        </Reveal>
        <Lines
          as="h1"
          lines={lines}
          className={`mt-5 text-[2.6rem] leading-[1.03] sm:text-6xl md:text-7xl ${upper ? "max-w-full" : "max-w-4xl"}`}
        />
        <Reveal delay={300}>
          <p className="mt-7 max-w-xl text-base leading-relaxed text-ink-foreground/85 sm:text-lg">{intro}</p>
        </Reveal>
        {children && (
          <Reveal delay={450} className="mt-9 flex flex-wrap gap-3">
            {children}
          </Reveal>
        )}
      </div>
    </section>
  );
}

export function SectionHead({
  eyebrow,
  lines,
  intro,
  light = false,
}: {
  eyebrow: string;
  lines: string[];
  intro?: string;
  light?: boolean;
}) {
  return (
    <div className="max-w-3xl">
      <Reveal as="p" className={`eyebrow ${light ? "text-ink-foreground/60" : "text-accent"}`}>
        {eyebrow}
      </Reveal>
      <Lines lines={lines} className="mt-5 text-4xl leading-[1.05] sm:text-5xl md:text-6xl" />
      {intro && (
        <Reveal delay={200}>
          <p
            className={`mt-6 max-w-2xl text-base leading-relaxed sm:text-lg ${light ? "text-ink-foreground/75" : "text-muted-foreground"}`}
          >
            {intro}
          </p>
        </Reveal>
      )}
    </div>
  );
}

export function CtaBand({
  title,
  text,
  eyebrow,
}: {
  title?: string[];
  text?: string;
  eyebrow?: string;
}) {
  const estimateCta = usePage<{ estimateCta?: EstimateCta }>().props.estimateCta;
  const lines =
    title ??
    estimateCta?.title ??
    ["Tell us about your project.", "Let's talk about the next step."];
  const body =
    text ??
    estimateCta?.text ??
    "Share a few details about your property and what you have in mind. We'll follow up to discuss the work and arrange an estimate.";
  const overline = eyebrow ?? estimateCta?.eyebrow ?? "Request an estimate";

  return (
    <section className="bg-secondary">
      <div className="mx-auto grid max-w-7xl items-end gap-10 px-5 py-20 sm:px-8 md:grid-cols-[1.5fr_1fr] md:py-28">
        <div>
          <Reveal as="p" className="eyebrow text-accent">
            {overline}
          </Reveal>
          <Lines lines={lines} className="mt-5 text-4xl leading-[1.05] sm:text-5xl" />
        </div>
        <Reveal delay={200}>
          <p className="text-base leading-relaxed text-secondary-foreground/80">{body}</p>
          <div className="mt-8">
            <CtaLink />
          </div>
        </Reveal>
      </div>
    </section>
  );
}