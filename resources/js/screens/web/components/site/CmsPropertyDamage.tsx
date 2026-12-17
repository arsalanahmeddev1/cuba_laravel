import { useEffect, useRef } from "react";
import { Link } from "@inertiajs/react";
import { ArrowUpRight } from "lucide-react";

export type PropertyDamageService = {
  id: string;
  title: string;
  description: string;
  url: string;
};

export type PropertyDamageData = {
  content: string;
  disclaimer: string;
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
 * Homepage Property Damage & Restoration — intro/disclaimer from home CMS,
 * service cards from featured restoration listings (single source of truth).
 */
export function CmsPropertyDamage({
  section,
  items,
}: {
  section: PropertyDamageData;
  items: PropertyDamageService[];
}) {
  const rootRef = useRef<HTMLElement>(null);

  useEffect(
    () => observeReveals(rootRef.current),
    [section.content, section.disclaimer, items],
  );

  return (
    <section ref={rootRef} className="bg-secondary/50">
      <div className="mx-auto max-w-7xl px-5 py-20 sm:px-8 md:py-28">
        <div
          className="cms-property-damage-head"
          dangerouslySetInnerHTML={{ __html: section.content }}
        />
        <div className="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
          {items.map((item, i) => (
            <Link
              key={item.id || `${item.title}-${i}`}
              href={item.url || "/restoration"}
              className="group border-t border-border pt-5"
            >
              <h3 className="text-2xl">{item.title}</h3>
              <p className="mt-4 text-sm leading-relaxed text-muted-foreground">{item.description}</p>
              <ArrowUpRight className="mt-5 size-5 transition-transform group-hover:translate-x-1" />
            </Link>
          ))}
        </div>
        {section.disclaimer ? (
          <div
            className="cms-property-damage-disclaimer"
            dangerouslySetInnerHTML={{ __html: section.disclaimer }}
          />
        ) : null}
      </div>
    </section>
  );
}
