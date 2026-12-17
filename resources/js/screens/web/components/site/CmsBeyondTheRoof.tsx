import { useEffect, useRef } from "react";
import { Link } from "@inertiajs/react";
import { ArrowUpRight } from "lucide-react";
import { MaskImage, Reveal } from "@/components/site/Reveal";

export type BeyondTheRoofService = {
  id: string;
  title: string;
  image: string | null;
  image_alt: string;
  image_w: number;
  image_h: number;
  url: string;
};

export type BeyondTheRoofAlsoLink = {
  id: string;
  title: string;
  url: string;
};

export type BeyondTheRoofData = {
  content: string;
  also_links: BeyondTheRoofAlsoLink[];
  attributes: BeyondTheRoofService[];
};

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
 * CMS homepage Beyond the Roof — head from CKEditor,
 * service cards from featured categories, Also links from attributes.
 */
export function CmsBeyondTheRoof({ section }: { section: BeyondTheRoofData }) {
  const rootRef = useRef<HTMLElement>(null);
  const alsoLinks = section.also_links ?? [];

  useEffect(
    () => observeReveals(rootRef.current),
    [section.content, alsoLinks, section.attributes],
  );

  return (
    <section ref={rootRef} className="bg-secondary/60">
      <div className="mx-auto max-w-7xl px-5 py-24 sm:px-8 md:py-32">
        <div
          className="cms-beyond-the-roof-head"
          dangerouslySetInnerHTML={{ __html: section.content }}
        />
        <div className="mt-14 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
          {section.attributes.map((s, i) => (
            <Link key={s.id || `${s.title}-${i}`} href={s.url || "#"} className="group block">
              {s.image ? (
                <MaskImage
                  src={s.image}
                  alt={s.image_alt || s.title}
                  w={s.image_w || 1200}
                  h={s.image_h || 800}
                  delay={(i % 3) * 100}
                  className="img-zoom aspect-[4/3]"
                />
              ) : (
                <div className="aspect-[4/3] bg-muted" />
              )}
              <div className="mt-4 flex items-center justify-between">
                <h3 className="text-2xl">{s.title}</h3>
                <ArrowUpRight className="size-5 transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" />
              </div>
            </Link>
          ))}
        </div>
        {alsoLinks.length > 0 ? (
          <Reveal>
            <div className="mt-14 flex flex-wrap gap-x-8 gap-y-3 border-t border-border pt-8 text-sm">
              <span className="eyebrow text-muted-foreground">Also</span>
              {alsoLinks.map((link, i) => (
                <Link
                  key={link.id || `${link.title}-${i}`}
                  href={link.url || "#"}
                  className="link-underline"
                >
                  {link.title}
                </Link>
              ))}
            </div>
          </Reveal>
        ) : null}
      </div>
    </section>
  );
}
