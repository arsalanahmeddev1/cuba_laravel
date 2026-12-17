import { useEffect, useRef } from "react";
import { Reveal } from "@/components/site/Reveal";

export type OurApproachAttribute = {
  id?: string;
  text: string;
};

export type OurApproachData = {
  logo_path: string | null;
  logo_alt?: string | null;
  left_content: string;
  right_content: string;
  attributes: OurApproachAttribute[];
};

/**
 * Split left CMS HTML so the experience caption stays under the logo (original shell)
 * while eyebrow + line-mask heading remain outside the w-64 logo block.
 */
function splitLeftContent(html: string): { caption: string; body: string } {
  const trimmed = html.trim();
  const match = trimmed.match(/^(<p\b[^>]*>[\s\S]*?<\/p>)\s*([\s\S]*)$/i);
  if (!match) {
    return { caption: "", body: trimmed };
  }

  return { caption: match[1], body: match[2] };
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

  // is-in must land on the heading that wraps .line-mask (see .is-in > .line-mask > span).
  root.querySelectorAll(".reveal, h2, h3").forEach((el) => io.observe(el));
  return () => io.disconnect();
}

/**
 * CMS-driven "Our Approach" that reuses the original two-column Home shell.
 */
export function CmsOurApproach({ section }: { section: OurApproachData }) {
  const leftBodyRef = useRef<HTMLDivElement>(null);
  const rightRef = useRef<HTMLDivElement>(null);
  const { caption, body } = splitLeftContent(section.left_content || "");
  const items = (section.attributes || []).filter((item) => item?.text?.trim());

  useEffect(() => observeReveals(leftBodyRef.current), [body]);
  useEffect(() => observeReveals(rightRef.current), [section.right_content]);

  return (
    <section className="mx-auto grid max-w-7xl gap-12 px-5 py-24 sm:px-8 md:grid-cols-[1fr_1.1fr] md:py-36">
      <div>
        <Reveal className="mb-10 w-64 text-center">
          {section.logo_path ? (
            <img
              src={section.logo_path}
              alt={section.logo_alt || "San Souci Roofing & General Contracting"}
              width={832}
              height={551}
              className="h-auto w-full"
            />
          ) : null}
          {caption ? <div dangerouslySetInnerHTML={{ __html: caption }} /> : null}
        </Reveal>
        {body ? (
          <div
            ref={leftBodyRef}
            className="cms-our-approach-left"
            dangerouslySetInnerHTML={{ __html: body }}
          />
        ) : null}
      </div>

      <Reveal delay={200} className="self-end space-y-6 text-lg leading-relaxed text-muted-foreground">
        {items.length > 0 ? (
          <ul className="space-y-3 text-base font-semibold text-foreground">
            {items.map((item, index) => (
              <li key={item.id || `${item.text}-${index}`} className="flex items-center gap-4">
                <span className="size-1.5 shrink-0 bg-accent" />
                {item.text}
              </li>
            ))}
          </ul>
        ) : null}
        {section.right_content ? (
          <div
            ref={rightRef}
            className="cms-our-approach-right space-y-6"
            dangerouslySetInnerHTML={{ __html: section.right_content }}
          />
        ) : null}
      </Reveal>
    </section>
  );
}
