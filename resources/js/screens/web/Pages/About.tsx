import { Head } from "@inertiajs/react";
import { SeoHead } from "@/lib/seo";
import { photos } from "@/data/photos";
import { CtaBand, PageHero, SectionHead } from "@/components/site/Blocks";
import { CmsPageHero, type HeroBannerData } from "@/components/site/CmsPageHero";
import { MaskImage, Reveal } from "@/components/site/Reveal";
import { brand } from "@/data/site";

type AboutIntroData = {
  content: string;
  media_path: string | null;
  media_alt: string;
  media_w: number;
  media_h: number;
};

type AboutValue = {
  id: string;
  title: string;
  description: string;
};

type AboutValuesData = {
  attributes: AboutValue[];
};

type AboutLogoData = {
  content: string;
  media_path: string | null;
  media_alt: string;
  media_w: number;
  media_h: number;
};

export default function About({
  hero,
  intro,
  values,
  logo,
}: {
  hero?: HeroBannerData | null;
  intro?: AboutIntroData | null;
  values?: AboutValuesData | null;
  logo?: AboutLogoData | null;
}) {
  const valueItems = values?.attributes ?? [];

  return (
    <>
      <Head>
        <SeoHead
          title="About Us"
          description="About San Souci Roofing & General Contracting, a division of San Souci Custom Carpentry & Snow Removal Inc."
        />
      </Head>
      {hero?.content ? (
        <CmsPageHero hero={hero} />
      ) : (
        <PageHero
          eyebrow="About San Souci"
          lines={["Specialized roofing.", "A custom carpentry foundation."]}
          intro="We bring specialized roofing together with high-end finish carpentry, millwork, remodeling, and general contracting."
          photo={photos.portico}
        />
      )}

      {intro?.content || intro?.media_path ? (
        <section className="mx-auto grid max-w-7xl gap-14 px-5 py-24 sm:px-8 md:grid-cols-2 md:items-center md:py-32">
          <div
            className="cms-about-intro"
            dangerouslySetInnerHTML={{ __html: intro?.content ?? "" }}
          />
          {intro?.media_path ? (
            <MaskImage
              src={intro.media_path}
              alt={intro.media_alt || ""}
              w={intro.media_w || 1206}
              h={intro.media_h || 557}
              className="aspect-[4/5]"
            />
          ) : (
            <div className="aspect-[4/5]" />
          )}
        </section>
      ) : (
        <section className="mx-auto grid max-w-7xl gap-14 px-5 py-24 sm:px-8 md:grid-cols-2 md:items-center md:py-32">
          <div>
            <SectionHead eyebrow="Who we are" lines={["Built on carpentry.", "Focused on roofing."]} />
            <Reveal delay={200} className="mt-8 space-y-5 leading-relaxed text-muted-foreground">
              <p>A division of San Souci Custom Carpentry &amp; Snow Removal Inc.</p>
              <p>
                Our focus is roofing — from conventional asphalt shingle roofs to cedar shake, copper, and custom
                flashing. Our custom carpentry background also shapes our millwork, interior trim, and finish work. We
                take on remodeling, general contracting, kitchens and bathrooms, and exterior improvements, with
                painting included where the project needs it.
              </p>
              <p>If you can dream it, let’s talk about how we can build it.</p>
              <p>
                Whatever the project, the goal is the same: work done with purpose, communicated clearly and finished
                with attention.
              </p>
            </Reveal>
          </div>
          <MaskImage
            src={photos.cedarCupola.src}
            alt={photos.cedarCupola.alt}
            w={1206}
            h={557}
            className="aspect-[4/5]"
          />
        </section>
      )}

      {valueItems.length > 0 ? (
        <section className="bg-ink text-ink-foreground">
          <div className="mx-auto grid max-w-7xl gap-10 px-5 py-24 sm:px-8 md:grid-cols-3">
            {valueItems.map((item, i) => (
              <Reveal key={item.id || `${item.title}-${i}`} delay={i * 120} className="border-t border-ink-foreground/20 pt-6">
                <h3 className="text-3xl">{item.title}</h3>
                <p className="mt-3 text-sm leading-relaxed text-ink-foreground/70">{item.description}</p>
              </Reveal>
            ))}
          </div>
        </section>
      ) : (
        <section className="bg-ink text-ink-foreground">
          <div className="mx-auto grid max-w-7xl gap-10 px-5 py-24 sm:px-8 md:grid-cols-3">
            {(
              [
                ["Craftsmanship", "We take pride in the details — the ones you see, and the ones behind the finished surface."],
                ["Respect", "Your home is treated carefully, and your questions get straight answers."],
                ["Range", "Roofing first, with the capability to handle the work around it."],
              ] as const
            ).map(([t, d], i) => (
              <Reveal key={t} delay={i * 120} className="border-t border-ink-foreground/20 pt-6">
                <h3 className="text-3xl">{t}</h3>
                <p className="mt-3 text-sm leading-relaxed text-ink-foreground/70">{d}</p>
              </Reveal>
            ))}
          </div>
        </section>
      )}

      {logo?.media_path || logo?.content ? (
        <section className="mx-auto max-w-7xl px-5 py-20 text-center sm:px-8">
          <Reveal>
            {logo?.media_path ? (
              <img
                src={logo.media_path}
                alt={logo.media_alt || ""}
                width={logo.media_w || 832}
                height={logo.media_h || 551}
                loading="lazy"
                className="mx-auto h-auto w-64 sm:w-80"
              />
            ) : null}
            {logo?.content ? (
              <div
                className="cms-about-logo-copy"
                dangerouslySetInnerHTML={{ __html: logo.content }}
              />
            ) : null}
          </Reveal>
        </section>
      ) : (
        <section className="mx-auto max-w-7xl px-5 py-20 text-center sm:px-8">
          <Reveal>
            <img
              src="/logo/san-souci-logo.png"
              alt="San Souci Roofing & General Contracting logo"
              width={832}
              height={551}
              loading="lazy"
              className="mx-auto h-auto w-64 sm:w-80"
            />
            <p className="mt-6 text-sm text-muted-foreground">{brand.parent}</p>
          </Reveal>
        </section>
      )}

      <CtaBand />
    </>
  );
}
