import { useEffect, useRef } from "react";
import { MaskImage, Reveal } from "@/components/site/Reveal";

export type WhySanSouciAttribute = {
  id: string;
  title: string;
  description: string;
};

export type WhySanSouciData = {
  content: string;
  media_path: string | null;
  media_alt: string;
  media_w: number;
  media_h: number;
  attributes: WhySanSouciAttribute[];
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
 * CMS homepage Why San Souci — head from CKEditor, image from media field,
 * numbered features from attributes (order = display number).
 */
export function CmsWhySanSouci({ section }: { section: WhySanSouciData }) {
  const rootRef = useRef<HTMLElement>(null);

  useEffect(
    () => observeReveals(rootRef.current),
    [section.content, section.attributes, section.media_path],
  );

  return (
    <section ref={rootRef} className="mx-auto max-w-7xl px-5 py-24 sm:px-8 md:py-36">
      <div className="grid gap-14 md:grid-cols-2 md:items-center">
        {section.media_path ? (
          <MaskImage
            src={section.media_path}
            alt={section.media_alt || ""}
            w={section.media_w || 1206}
            h={section.media_h || 830}
            className="aspect-[4/5] md:order-2"
          />
        ) : (
          <div className="aspect-[4/5] md:order-2" />
        )}
        <div>
          <div
            className="cms-why-san-souci-head"
            dangerouslySetInnerHTML={{ __html: section.content }}
          />
          <ul className="mt-12 space-y-8">
            {section.attributes.map((item, i) => (
              <Reveal key={item.id || `${item.title}-${i}`} delay={i * 90}>
                <li className="grid grid-cols-[auto_1fr] gap-5 border-t border-border pt-6">
                  <span className="font-serif text-xl text-accent">{padNum(i)}</span>
                  <div>
                    <h3 className="text-2xl">{item.title}</h3>
                    <p className="mt-2 text-muted-foreground">{item.description}</p>
                  </div>
                </li>
              </Reveal>
            ))}
          </ul>
        </div>
      </div>
    </section>
  );
}
