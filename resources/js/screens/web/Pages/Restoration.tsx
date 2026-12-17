import { useEffect, useRef } from "react";
import { Head } from "@inertiajs/react";
import { SeoHead } from "@/lib/seo";
import { CtaBand, CtaLink, PageHero } from "@/components/site/Blocks";
import { CmsPageHero, type HeroBannerData } from "@/components/site/CmsPageHero";
import { Lines, Reveal } from "@/components/site/Reveal";

type RestorationListing = {
  id: string;
  title: string;
  home_title: string;
  description: string;
  url: string;
  featured: boolean;
  featured_order: number;
  heading_lines: string[];
  body: string;
  points: string[];
};

type CtaData = {
  content: string;
};

const fallbackBlocks: { id: string; title: string; lines: string[]; text: string; points?: string[] }[] = [
  {
    id: "water-damage",
    title: "Water damage",
    lines: ["Repair what", "the water reached."],
    text: "We assess the affected areas, remove and replace damaged materials and repair the source where it's part of our work, such as roofing and flashing.",
    points: [
      "Assessment of affected areas",
      "Removal and replacement of damaged materials",
      "Roof and flashing repairs at the source",
    ],
  },
  {
    id: "mold-related",
    title: "Mold-related services",
    lines: ["A clear conversation", "about moisture and mold."],
    text: "Tell us about visible mold or ongoing moisture. We’ll discuss the situation and clarify which work is appropriate before agreeing a repair scope.",
  },
  {
    id: "fire-damage",
    title: "Fire damage services",
    lines: ["Talk through", "the work ahead."],
    text: "Share the details of fire-related damage to your property. We’ll discuss which building repairs we can undertake and what the next steps involve.",
  },
  {
    id: "insurance-claims",
    title: "Insurance claims assistance",
    lines: ["Help with", "the paperwork side."],
    text: "We can help document the damage and the work required, so you have clear information to share with your insurance company. We do not act as insurance adjusters or guarantee claim approval.",
  },
];

function padNum(index: number): string {
  return String(index + 1).padStart(2, "0");
}

function anchorId(item: { id?: string; url?: string }, index: number): string {
  if (item.id) return item.id;
  const hash = item.url?.includes("#") ? item.url.split("#")[1] : "";
  return hash || `restoration-${index + 1}`;
}

function observeReveals(root: HTMLElement | null) {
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
  root.querySelectorAll(".reveal, h1, h2, h3").forEach((el) => io.observe(el));
  return () => io.disconnect();
}

function CmsHtmlBlock({ html, className = "" }: { html: string; className?: string }) {
  const ref = useRef<HTMLDivElement>(null);
  useEffect(() => observeReveals(ref.current), [html]);
  return <div ref={ref} className={className} dangerouslySetInnerHTML={{ __html: html }} />;
}

export default function Restoration({
  hero,
  listings,
  cta,
}: {
  hero?: HeroBannerData | null;
  listings?: RestorationListing[] | null;
  cta?: CtaData | null;
}) {
  const blocks =
    listings && listings.length > 0
      ? listings.map((item) => ({
          id: item.id,
          title: item.title,
          lines: item.heading_lines?.length ? item.heading_lines : [item.title],
          text: item.body,
          points: item.points?.length ? item.points : undefined,
          url: item.url,
        }))
      : fallbackBlocks;

  return (
    <>
      <Head>
        <SeoHead
          title="Water Damage & Mold Services"
          description="Water damage services, mold-related inquiries, fire damage inquiries and insurance claims assistance from San Souci Roofing & General Contracting."
        />
      </Head>

      {hero?.content ? (
        <CmsPageHero hero={hero} />
      ) : (
        <PageHero
          eyebrow="Water Damage & Mold Services"
          lines={["Putting things right", "after water damage."]}
          intro="When water gets in — through a roof, a wall or a plumbing failure — the repairs need to be done carefully. We help restore the affected areas and guide you through the next steps."
        >
          <CtaLink variant="light" />
        </PageHero>
      )}

      {blocks.map((b, i) => (
        <section key={b.id || b.title} id={anchorId(b, i)} className={i % 2 ? "bg-secondary/50" : ""}>
          <div className="mx-auto grid max-w-7xl gap-12 px-5 py-20 sm:px-8 md:items-center md:gap-16 md:py-28 md:grid-cols-[1fr_1.2fr]">
            <Reveal className="hidden md:block">
              <span className="font-serif text-[9rem] leading-none text-warm-gray">{padNum(i)}</span>
            </Reveal>
            <div>
              <Reveal as="p" className="eyebrow text-accent">
                {b.title}
              </Reveal>
              <Lines lines={b.lines} className="mt-5 text-4xl leading-[1.05] sm:text-5xl" />
              <Reveal delay={150}>
                <p className="mt-6 leading-relaxed text-muted-foreground">{b.text}</p>
              </Reveal>
              {b.points && b.points.length > 0 ? (
                <Reveal delay={220}>
                  <ul className="mt-8 space-y-3 border-t border-border pt-6">
                    {b.points.map((pt) => (
                      <li key={pt} className="flex gap-3 text-sm">
                        <span className="mt-2 h-px w-5 shrink-0 bg-accent" />
                        {pt}
                      </li>
                    ))}
                  </ul>
                </Reveal>
              ) : null}
              <Reveal delay={280} className="mt-10">
                <CtaLink />
              </Reveal>
            </div>
          </div>
        </section>
      ))}

      {cta?.content ? (
        <section className="bg-secondary">
          <div className="mx-auto px-5 py-20 sm:px-8 md:py-28">
            <CmsHtmlBlock html={cta.content} />
          </div>
        </section>
      ) : (
        <CtaBand />
      )}
    </>
  );
}
