import { useEffect, useRef } from "react";
import { Reveal } from "@/components/site/Reveal";

export type HowProjectsWorkStep = {
  id: string;
  title: string;
  description: string;
};

export type HowProjectsWorkData = {
  content: string;
  attributes: HowProjectsWorkStep[];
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
 * CMS homepage How projects work — head from CKEditor,
 * numbered steps from attributes (order = display number).
 */
export function CmsHowProjectsWork({ section }: { section: HowProjectsWorkData }) {
  const rootRef = useRef<HTMLElement>(null);

  useEffect(
    () => observeReveals(rootRef.current),
    [section.content, section.attributes],
  );

  return (
    <section ref={rootRef} className="bg-navy text-navy-foreground">
      <div className="mx-auto max-w-7xl px-5 py-24 sm:px-8 md:py-32">
        <div
          className="cms-how-projects-work-head"
          dangerouslySetInnerHTML={{ __html: section.content }}
        />
        <ol className="mt-16 grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
          {(section.attributes ?? []).map((step, i) => (
            <Reveal key={step.id || `${step.title}-${i}`} delay={i * 120}>
              <li className="border-t border-navy-foreground/30 pt-6">
                <span className="font-serif text-5xl text-navy-foreground/40">{i + 1}</span>
                <h3 className="mt-4 text-2xl">{step.title}</h3>
                <p className="mt-3 text-sm leading-relaxed text-navy-foreground/75">{step.description}</p>
              </li>
            </Reveal>
          ))}
        </ol>
      </div>
    </section>
  );
}
