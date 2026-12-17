import { useEffect, useRef } from "react";
import { Head } from "@inertiajs/react";
import { SeoHead } from "@/lib/seo";
import { photos, roofingPhotos, type Photo } from "@/data/photos";
import { CtaBand, CtaLink, PageHero } from "@/components/site/Blocks";
import { CmsPageHero, type HeroBannerData } from "@/components/site/CmsPageHero";
import { Lines, MaskImage, Reveal } from "@/components/site/Reveal";
import { PhotoGrid } from "@/components/site/Gallery";
import { Accordion, AccordionContent, AccordionItem, AccordionTrigger } from "@/components/ui/accordion";

type RoofingListing = {
  id: string;
  title: string;
  description: string;
  image: string | null;
  image_alt: string;
  image_w: number;
  image_h: number;
  url: string;
  featured: boolean;
  heading_lines: string[];
  body: string[];
  points: string[];
  short: string;
  second_image: string | null;
  second_image_alt: string;
  second_image_w: number;
  second_image_h: number;
};

type ProjectsData = {
  content: string;
  photos: Photo[];
};

type FaqData = {
  content: string;
  items: { id: string; question: string; answer: string }[];
};

type CtaData = {
  content: string;
};

const fallbackSections: { id: string; n: string; title: string; short: string; lines: string[]; body: string[]; points: string[]; main: Photo; second?: Photo }[] = [
  { id: "cedar-shake", n: "01", title: "Cedar Shake Roofing", short: "cedar shake", lines: ["Natural texture,", "lasting character."], body: ["Cedar shake brings a warmth and depth that few roofing materials can match. Each shake is unique, so the finished roof has an organic, hand-built quality that suits traditional, coastal and shingle-style homes.", "Over time, cedar naturally weathers from honey tones toward a soft silver-gray — part of the appeal for many homeowners."], points: ["Suits traditional and shingle-style architecture", "Distinctive texture and shadow lines", "Careful detailing at valleys, dormers and towers"], main: photos.cedarEstate, second: photos.cedarCupola },
  { id: "asphalt", n: "02", title: "Architectural Asphalt Roofing", short: "asphalt roofing", lines: ["Dimension and depth", "for every style of home."], body: ["Architectural (dimensional) asphalt shingles are layered to create depth and shadow, giving a roof more visual interest than flat three-tab shingles.", "Available in a broad range of colors, they adapt well to colonials, ranches, brick homes and contemporary designs alike."], points: ["Layered, dimensional appearance", "Wide range of colors and profiles", "A practical choice for many homes"], main: photos.asphaltAerial, second: photos.asphaltBrick },
  { id: "copper", n: "03", title: "Copper Roofing", short: "copper roofing", lines: ["A material that", "finishes a home."], body: ["Copper is chosen for its beauty as much as its function. Used on bays, porch roofs, cupolas and accents, it begins with a bright metallic glow and develops a natural patina over the years.", "Copper work calls for careful forming and joining — it's craft-driven work we take pride in."], points: ["Accent roofs, bays and cupolas", "Develops a natural patina over time", "Formed and fitted with precision"], main: photos.copperCap },
  { id: "flashing", n: "04", title: "Custom Copper Flashing & Details", short: "copper flashing", lines: ["The details that", "protect the roofline."], body: ["Flashing is where roofs meet chimneys, walls and transitions — the places water looks for a way in. Custom copper flashing handles that job while adding a refined finish to the roofline.", "Every chimney and transition is a little different, so we form flashing to fit the conditions on site."], points: ["Chimney flashing and crickets", "Wall and roof-to-roof transitions", "Formed to fit each condition"], main: photos.copperFlashing },
];

const fallbackFaqs: [string, string][] = [
  ["How do I choose between cedar, asphalt and copper?", "It depends on your home's architecture, the look you want, your budget and how you plan to maintain the roof. We'll walk through the options with you during the estimate."],
  ["Do you repair roofs as well as replace them?", "Yes — tell us what you're seeing in the estimate form, and we'll talk through whether a repair or replacement makes more sense."],
  ["Can you add copper details to an asphalt or cedar roof?", "Often, yes. Copper flashing, chimney details and accent roofs are commonly combined with other roofing materials."],
  ["What happens after I request an estimate?", "We'll contact you using your preferred method to learn more and arrange a time to see the property."],
];

function padNum(index: number): string {
  return String(index + 1).padStart(2, "0");
}

function anchorId(item: RoofingListing, index: number): string {
  if (item.id) return item.id;
  const hash = item.url?.includes("#") ? item.url.split("#")[1] : "";
  return hash || `roofing-${index + 1}`;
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

export default function Roofing({
  hero,
  roofingListings,
  projects,
  faq,
  cta,
}: {
  hero?: HeroBannerData | null;
  roofingListings?: RoofingListing[] | null;
  projects?: ProjectsData | null;
  faq?: FaqData | null;
  cta?: CtaData | null;
}) {
  const cmsItems = (roofingListings ?? []).filter((item) => item.title);
  const useCms = cmsItems.length > 0;
  const projectPhotos = (projects?.photos ?? []).filter((p) => p.src) as Photo[];
  const faqItems = faq?.items ?? [];

  return (
    <>
      <Head>
        <SeoHead
          title="Roofing — Cedar Shake, Architectural Asphalt & Copper"
          description="Cedar shake roofing, architectural asphalt roofing, copper roofing and custom copper flashing from San Souci Roofing & General Contracting."
        />
      </Head>

      {hero?.content ? (
        <CmsPageHero hero={hero} />
      ) : (
        <PageHero eyebrow="Roofing" lines={["Roofing that brings", "protection and character", "to your property."]} intro="We handle conventional residential asphalt roofs as well as specialized cedar shake and copper roofing, with custom flashing fitted to your home." photo={photos.cedarCupola}>
          <CtaLink variant="light" />
        </PageHero>
      )}

      <nav aria-label="Roofing types" className="sticky top-16 z-30 border-b border-border bg-background/90 backdrop-blur-md">
        <ul className="mx-auto flex max-w-7xl gap-6 overflow-x-auto px-5 py-4 text-sm sm:px-8 [scrollbar-width:none]">
          {useCms
            ? cmsItems.map((s, i) => (
                <li key={anchorId(s, i)} className="shrink-0">
                  <a href={`#${anchorId(s, i)}`} className="link-underline whitespace-nowrap">
                    <span className="mr-2 text-muted-foreground">{padNum(i)}</span>
                    {s.title}
                  </a>
                </li>
              ))
            : fallbackSections.map((s) => (
                <li key={s.id} className="shrink-0">
                  <a href={`#${s.id}`} className="link-underline whitespace-nowrap">
                    <span className="mr-2 text-muted-foreground">{s.n}</span>
                    {s.title}
                  </a>
                </li>
              ))}
        </ul>
      </nav>

      {useCms
        ? cmsItems.map((s, i) => {
            const id = anchorId(s, i);
            const lines = s.heading_lines.length ? s.heading_lines : [s.title];
            const body = s.body.length ? s.body : s.description ? [s.description] : [];
            return (
              <section key={id} id={id} className={`scroll-mt-32 ${i % 2 ? "bg-secondary/50" : ""}`}>
                <div className="mx-auto grid max-w-7xl gap-12 px-5 py-24 sm:px-8 md:grid-cols-2 md:items-center md:gap-16 md:py-32">
                  <div className={`relative ${i % 2 ? "md:order-2" : ""}`}>
                    {s.image ? (
                      <MaskImage src={s.image} alt={s.image_alt || s.title} w={s.image_w || 1200} h={s.image_h || 800} className="aspect-[4/5]" />
                    ) : null}
                    {s.second_image ? (
                      <MaskImage
                        src={s.second_image}
                        alt={s.second_image_alt || s.title}
                        w={s.second_image_w || 1200}
                        h={s.second_image_h || 800}
                        delay={250}
                        className={`absolute -bottom-10 hidden aspect-square w-2/5 border-8 border-background md:block ${i % 2 ? "-left-10" : "-right-10"}`}
                      />
                    ) : null}
                  </div>
                  <div>
                    <Reveal as="p" className="eyebrow text-accent">
                      {padNum(i)} — {s.title}
                    </Reveal>
                    <Lines lines={lines} className="mt-5 text-4xl leading-[1.05] sm:text-5xl" />
                    {body.length > 0 ? (
                      <Reveal delay={150} className="mt-7 space-y-4 text-muted-foreground">
                        {body.map((b) => (
                          <p key={b} className="leading-relaxed">
                            {b}
                          </p>
                        ))}
                      </Reveal>
                    ) : null}
                    <Reveal delay={250}>
                      {s.points.length > 0 ? (
                        <ul className="mt-8 space-y-3 border-t border-border pt-6">
                          {s.points.map((pt) => (
                            <li key={pt} className="flex gap-3 text-sm">
                              <span className="mt-2 h-px w-5 shrink-0 bg-accent" />
                              {pt}
                            </li>
                          ))}
                        </ul>
                      ) : null}
                      <div className="mt-10">
                        <CtaLink>Ask about {s.short || s.title.toLowerCase()}</CtaLink>
                      </div>
                    </Reveal>
                  </div>
                </div>
              </section>
            );
          })
        : fallbackSections.map((s, i) => (
            <section key={s.id} id={s.id} className={`scroll-mt-32 ${i % 2 ? "bg-secondary/50" : ""}`}>
              <div className="mx-auto grid max-w-7xl gap-12 px-5 py-24 sm:px-8 md:grid-cols-2 md:items-center md:gap-16 md:py-32">
                <div className={`relative ${i % 2 ? "md:order-2" : ""}`}>
                  <MaskImage src={s.main.src} alt={s.main.alt} w={s.main.w} h={s.main.h} className="aspect-[4/5]" />
                  {s.second && (
                    <MaskImage
                      src={s.second.src}
                      alt={s.second.alt}
                      w={s.second.w}
                      h={s.second.h}
                      delay={250}
                      className={`absolute -bottom-10 hidden aspect-square w-2/5 border-8 border-background md:block ${i % 2 ? "-left-10" : "-right-10"}`}
                    />
                  )}
                </div>
                <div>
                  <Reveal as="p" className="eyebrow text-accent">
                    {s.n} — {s.title}
                  </Reveal>
                  <Lines lines={s.lines} className="mt-5 text-4xl leading-[1.05] sm:text-5xl" />
                  <Reveal delay={150} className="mt-7 space-y-4 text-muted-foreground">
                    {s.body.map((b) => (
                      <p key={b} className="leading-relaxed">
                        {b}
                      </p>
                    ))}
                  </Reveal>
                  <Reveal delay={250}>
                    <ul className="mt-8 space-y-3 border-t border-border pt-6">
                      {s.points.map((pt) => (
                        <li key={pt} className="flex gap-3 text-sm">
                          <span className="mt-2 h-px w-5 shrink-0 bg-accent" />
                          {pt}
                        </li>
                      ))}
                    </ul>
                    <div className="mt-10">
                      <CtaLink>Ask about {s.short}</CtaLink>
                    </div>
                  </Reveal>
                </div>
              </div>
            </section>
          ))}

      <section className="mx-auto max-w-7xl px-5 py-24 sm:px-8">
        {projects?.content ? (
          <CmsHtmlBlock html={projects.content} />
        ) : (
          <>
            <Reveal as="p" className="eyebrow text-accent">
              Roofing projects
            </Reveal>
            <Lines lines={["Everyday homes.", "Specialized details."]} className="mb-12 mt-5 text-4xl sm:text-5xl" />
          </>
        )}
        <PhotoGrid items={projectPhotos.length ? projectPhotos : roofingPhotos} />
      </section>

      <section className="mx-auto max-w-4xl px-5 py-24 sm:px-8 md:py-32">
        {faq?.content ? (
          <CmsHtmlBlock html={faq.content} />
        ) : (
          <>
            <Reveal as="p" className="eyebrow text-accent">
              Questions
            </Reveal>
            <Lines lines={["Roofing, explained simply."]} className="mt-5 text-4xl sm:text-5xl" />
          </>
        )}
        <Reveal delay={150}>
          <Accordion type="single" collapsible className="mt-10">
            {faqItems.length
              ? faqItems.map((item) => (
                  <AccordionItem key={item.id || item.question} value={item.question}>
                    <AccordionTrigger className="py-6 text-left font-serif text-xl hover:no-underline sm:text-2xl">{item.question}</AccordionTrigger>
                    <AccordionContent className="text-base leading-relaxed text-muted-foreground">{item.answer}</AccordionContent>
                  </AccordionItem>
                ))
              : fallbackFaqs.map(([q, a]) => (
                  <AccordionItem key={q} value={q}>
                    <AccordionTrigger className="py-6 text-left font-serif text-xl hover:no-underline sm:text-2xl">{q}</AccordionTrigger>
                    <AccordionContent className="text-base leading-relaxed text-muted-foreground">{a}</AccordionContent>
                  </AccordionItem>
                ))}
          </Accordion>
        </Reveal>
      </section>

      {cta?.content ? (
        <section className="bg-secondary">
          <div className="mx-auto max-w-7xl px-5 py-20 sm:px-8 md:py-28">
            <CmsHtmlBlock html={cta.content} />
          </div>
        </section>
      ) : (
        <CtaBand title={["Thinking about your roof?", "Let's take a look."]} />
      )}
    </>
  );
}
