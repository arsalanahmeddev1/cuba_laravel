import { useEffect, useRef } from "react";
import { PhotoGrid } from "@/components/site/Gallery";
import { Reveal } from "@/components/site/Reveal";

export type SelectedWorkPhoto = {
  id: string;
  image: string | null;
  image_alt: string;
  image_w: number;
  image_h: number;
};

export type SelectedWorkData = {
  content: string;
  footer: string;
  attributes: SelectedWorkPhoto[];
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
 * CMS homepage Selected Work — head/CTA + closing note from CKEditor,
 * masonry photos from attributes.
 */
export function CmsSelectedWork({ section }: { section: SelectedWorkData }) {
  const rootRef = useRef<HTMLElement>(null);
  const photos = (section.attributes ?? [])
    .filter((item) => Boolean(item.image))
    .map((item) => ({
      src: item.image as string,
      alt: item.image_alt || "",
      w: item.image_w || 1200,
      h: item.image_h || 800,
    }));

  useEffect(
    () => observeReveals(rootRef.current),
    [section.content, section.footer, section.attributes],
  );

  return (
    <section ref={rootRef} className="mx-auto max-w-7xl px-5 py-24 sm:px-8 md:py-36">
      <div
        className="cms-selected-work-head"
        dangerouslySetInnerHTML={{ __html: section.content }}
      />
      {photos.length > 0 ? (
        <div className="mt-14">
          <PhotoGrid items={photos} />
        </div>
      ) : null}
      {section.footer ? (
        <Reveal>
          <div
            className="cms-selected-work-footer"
            dangerouslySetInnerHTML={{ __html: section.footer }}
          />
        </Reveal>
      ) : null}
    </section>
  );
}
