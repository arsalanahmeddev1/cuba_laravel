import { useEffect, useRef } from "react";
import { Link } from "@inertiajs/react";
import { ArrowUpRight } from "lucide-react";
import { MaskImage, Reveal } from "@/components/site/Reveal";

export type FeaturedRoofingItem = {
  id: string;
  title: string;
  description: string;
  image: string | null;
  image_alt: string;
  image_w: number;
  image_h: number;
  url: string;
};

export type RoofingExpertiseData = {
  content: string;
};

function padNum(index: number): string {
  return String(index + 1).padStart(2, "0");
}

function observeReveals(root: HTMLElement | null) {
  if (!root) return () => {};
  if (!("IntersectionObserver" in window)) {
    root.querySelectorAll(".reveal, h2, h3").forEach((el) => el.classList.add("is-in"));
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
  root.querySelectorAll(".reveal, h2, h3").forEach((el) => io.observe(el));
  return () => io.disconnect();
}

/**
 * CMS homepage Roofing Expertise — intro/CTA from CKEditor, cards from featured roofing listings.
 */
export function CmsRoofingExpertise({
  section,
  items,
}: {
  section: RoofingExpertiseData;
  items: FeaturedRoofingItem[];
}) {
  const headRef = useRef<HTMLDivElement>(null);

  useEffect(() => observeReveals(headRef.current), [section.content]);

  return (
    <section className="bg-ink text-ink-foreground">
      <div className="mx-auto max-w-7xl px-5 py-24 sm:px-8 md:py-32">
        <div
          ref={headRef}
          className="cms-roofing-expertise-head"
          dangerouslySetInnerHTML={{ __html: section.content }}
        />
        <div className="mt-16 grid gap-6 md:grid-cols-3">
          {items.map((s, i) => (
            <Link key={s.id || `${s.title}-${i}`} href={s.url || "/roofing"} className="group block">
              {s.image ? (
                <MaskImage
                  src={s.image}
                  alt={s.image_alt || s.title}
                  w={s.image_w || 1200}
                  h={s.image_h || 800}
                  delay={i * 120}
                  className="img-zoom aspect-[4/3]"
                />
              ) : null}
              <Reveal delay={i * 120 + 200} className="mt-6">
                <div className="flex items-baseline justify-between border-t border-ink-foreground/20 pt-5">
                  <h3 className="text-3xl">{s.title}</h3>
                  <span className="font-serif text-lg text-ink-foreground/50">{padNum(i)}</span>
                </div>
                <p className="mt-3 text-sm leading-relaxed text-ink-foreground/70">{s.description}</p>
                <span className="mt-4 inline-flex items-center gap-1 text-xs font-semibold uppercase tracking-[0.18em] text-ink-foreground/90">
                  Learn more{" "}
                  <ArrowUpRight className="size-4 transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5" />
                </span>
              </Reveal>
            </Link>
          ))}
        </div>
      </div>
    </section>
  );
}
