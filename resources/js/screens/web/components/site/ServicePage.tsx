import type { ReactNode } from "react";
import { CtaBand, CtaLink, PageHero, type MediaPhoto } from "./Blocks";
import { CmsPageHero, type HeroBannerData } from "./CmsPageHero";
import { PhotoGrid } from "./Gallery";
import { Lines, MaskImage, Reveal } from "./Reveal";

export type ServicePhoto = MediaPhoto;

export interface ServiceBlock { title: string; lines: string[]; text: string; photo?: MediaPhoto; points?: string[] }

export function ServicePage({ eyebrow, lines, intro, hero, cmsHero, blocks, gallery, galleryTitle = "From our projects", note, extra }: {
  eyebrow: string; lines: string[]; intro: string; hero?: MediaPhoto; cmsHero?: HeroBannerData | null; blocks: ServiceBlock[]; gallery?: MediaPhoto[]; galleryTitle?: string; note?: ReactNode; extra?: ReactNode;
}) {
  return (
    <>
      {cmsHero?.content ? (
        <CmsPageHero hero={cmsHero} />
      ) : (
        <PageHero eyebrow={eyebrow} lines={lines} intro={intro} {...(hero ? { photo: hero } : {})}>
          <CtaLink variant="light" />
        </PageHero>
      )}
      {blocks.map((b, i) => (
        <section key={b.title} className={i % 2 ? "bg-secondary/50" : ""}>
          <div className={`mx-auto grid max-w-7xl gap-12 px-5 py-20 sm:px-8 md:items-center md:gap-16 md:py-28 ${b.photo ? "md:grid-cols-2" : "md:grid-cols-[1fr_1.2fr]"}`}>
            {b.photo ? (
              <MaskImage src={b.photo.src} alt={b.photo.alt} w={b.photo.w} h={b.photo.h} className={`aspect-[4/3] ${i % 2 ? "md:order-2" : ""}`} />
            ) : (
              <Reveal className="hidden md:block"><span className="font-serif text-[9rem] leading-none text-warm-gray">0{i + 1}</span></Reveal>
            )}
            <div>
              <Reveal as="p" className="eyebrow text-accent">{b.title}</Reveal>
              <Lines lines={b.lines} className="mt-5 text-4xl leading-[1.05] sm:text-5xl" />
              <Reveal delay={150}><p className="mt-6 leading-relaxed text-muted-foreground">{b.text}</p></Reveal>
              {b.points && (
                <Reveal delay={220}>
                  <ul className="mt-8 space-y-3 border-t border-border pt-6">
                    {b.points.map((pt) => <li key={pt} className="flex gap-3 text-sm"><span className="mt-2 h-px w-5 shrink-0 bg-accent" />{pt}</li>)}
                  </ul>
                </Reveal>
              )}
              <Reveal delay={280} className="mt-10"><CtaLink /></Reveal>
            </div>
          </div>
        </section>
      ))}
      {extra}
      {gallery && gallery.length > 0 && (
        <section className="mx-auto max-w-7xl px-5 py-24 sm:px-8">
          <Reveal as="p" className="eyebrow text-accent">Gallery</Reveal>
          <Lines lines={[galleryTitle]} className="mt-5 mb-12 text-4xl sm:text-5xl" />
          <PhotoGrid items={gallery} />
        </section>
      )}
      {note && <div className="mx-auto max-w-7xl px-5 pb-16 text-sm text-muted-foreground sm:px-8">{note}</div>}
      <CtaBand />
    </>
  );
}
