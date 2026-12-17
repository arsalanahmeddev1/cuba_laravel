import { useEffect, useRef } from "react";

export type HeroBannerData = {
  template: "default" | "home" | string;
  media_type: "image" | "video" | string;
  media_path: string | null;
  title?: string | null;
  content: string;
};

function observeHeroReveals(root: HTMLElement | null) {
  if (!root) return () => {};
  if (!("IntersectionObserver" in window)) {
    root.querySelectorAll(".reveal, h1, h2, h3").forEach((el) => el.classList.add("is-in"));
    return () => {};
  }

  const io = new IntersectionObserver(
    (entries) => {
      for (const entry of entries) {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-in");
          io.unobserve(entry.target);
        }
      }
    },
    { rootMargin: "0px 0px -8% 0px", threshold: 0.08 },
  );

  root.querySelectorAll(".reveal, h1.mt-5, h1.mt-6, h1.max-w-full, h1").forEach((el) => io.observe(el));
  return () => io.disconnect();
}

/**
 * CMS-driven hero that preserves the original PageHero shell.
 * Editable foreground HTML (eyebrow, heading lines, intro, CTAs) comes from CKEditor.
 * Without media, matches the text-only PageHero layout (e.g. Restoration).
 */
export function CmsPageHero({ hero }: { hero: HeroBannerData }) {
  const img = useRef<HTMLImageElement>(null);
  const contentRef = useRef<HTMLDivElement>(null);
  const isVideo =
    hero.media_type === "video" ||
    Boolean(hero.media_path && /\.(mp4|webm|mov|ogg)(\?|$)/i.test(hero.media_path));
  const upper = hero.template !== "default";
  const hasMedia = Boolean(hero.media_path);

  useEffect(() => {
    const el = img.current;
    if (!el || isVideo || !hasMedia) return;
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches || window.innerWidth < 768) return;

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
  }, [isVideo, hero.media_path, hasMedia]);

  useEffect(() => observeHeroReveals(contentRef.current), [hero.content]);

  if (!hasMedia) {
    return (
      <section className="relative overflow-hidden bg-ink text-ink-foreground">
        <div className="mx-auto max-w-7xl px-5 pb-24 pt-24 sm:px-8 md:pb-32 md:pt-36">
          <div
            ref={contentRef}
            className="cms-hero-content"
            dangerouslySetInnerHTML={{ __html: hero.content }}
          />
        </div>
      </section>
    );
  }

  return (
    <section
      className={`relative isolate flex min-h-[78svh] overflow-hidden bg-ink text-ink-foreground ${
        upper ? "items-start" : "items-end"
      }`}
    >
      <div className="absolute inset-0 -z-10 overflow-hidden">
        {isVideo ? (
          <video
            src={hero.media_path!}
            className="h-[115%] w-full object-cover"
            autoPlay
            muted
            loop
            playsInline
          />
        ) : (
          <img
            ref={img}
            src={hero.media_path!}
            alt=""
            width={1920}
            height={1440}
            fetchPriority="high"
            className="hero-zoom h-[115%] w-full object-cover will-change-transform"
          />
        )}
      </div>

      <div
        className={`absolute inset-0 -z-10 ${
          upper ? "bg-linear-to-b from-ink/85 via-ink/50 to-ink/10" : "bg-linear-to-t from-ink via-ink/55 to-ink/10"
        }`}
      />

      <div
        className={`mx-auto w-full max-w-7xl px-5 pb-16 sm:px-8 md:pb-24 ${
          upper ? "pt-10 md:pt-14" : "pt-40"
        }`}
      >
        {!upper && hero.title ? (
          <h1 className="max-w-4xl text-[2.6rem] leading-[1.03] sm:text-6xl md:text-7xl">{hero.title}</h1>
        ) : null}

        <div
          ref={contentRef}
          className="cms-hero-content"
          dangerouslySetInnerHTML={{ __html: hero.content }}
        />
      </div>
    </section>
  );
}
