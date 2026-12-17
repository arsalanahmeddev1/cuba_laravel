import { Head, Link } from "@inertiajs/react";
import { SeoHead } from "@/lib/seo";
import { ArrowUpRight } from "lucide-react";
import { photos } from "@/data/photos";
import { CtaBand, CtaLink, PageHero, SectionHead } from "@/components/site/Blocks";
import { CmsPageHero, type HeroBannerData } from "@/components/site/CmsPageHero";
import { CmsOurApproach, type OurApproachData } from "@/components/site/CmsOurApproach";
import { CmsRoofingExpertise, type FeaturedRoofingItem, type RoofingExpertiseData } from "@/components/site/CmsRoofingExpertise";
import { CmsPropertyDamage, type PropertyDamageData, type PropertyDamageService } from "@/components/site/CmsPropertyDamage";
import { CmsWhySanSouci, type WhySanSouciData } from "@/components/site/CmsWhySanSouci";
import { CmsBeyondTheRoof, type BeyondTheRoofData } from "@/components/site/CmsBeyondTheRoof";
import { CmsSelectedWork, type SelectedWorkData } from "@/components/site/CmsSelectedWork";
import { CmsHowProjectsWork, type HowProjectsWorkData } from "@/components/site/CmsHowProjectsWork";
import { Lines, MaskImage, Reveal } from "@/components/site/Reveal";
import { PhotoGrid } from "@/components/site/Gallery";

const jsonLd = {
  "@context": "https://schema.org",
  "@type": "RoofingContractor",
  name: "San Souci Roofing & General Contracting",
  parentOrganization: { "@type": "Organization", name: "San Souci Custom Carpentry & Snow Removal Inc." },
  description: "Roofing-led general contracting company specialising in cedar shake, architectural asphalt and copper roofing, with siding, remodeling, decks, new construction, restoration and snow removal services.",
  knowsAbout: ["Cedar shake roofing", "Architectural asphalt roofing", "Copper roofing", "Copper flashing", "Siding", "Remodeling", "Deck construction", "New construction", "Snow removal"],
};

const specialties = [
  { id: "cedar-shake", n: "01", title: "Cedar Shake", text: "Natural wood with texture and depth that weathers into a soft, silvered character over time.", photo: photos.cedarEstate },
  { id: "asphalt", n: "02", title: "Architectural Asphalt", text: "Dimensional shingles that add shadow lines and a tailored look across a wide range of homes.", photo: photos.asphaltAerial },
  { id: "copper", n: "03", title: "Copper & Custom Flashing", text: "Hand-formed copper details at chimneys and transitions — functional work that also finishes the roofline.", photo: photos.copperFlashing },
] as const;

const services = [
  { to: "/siding", title: "Siding", photo: photos.sidingColonial },
  { to: "/new-construction", title: "New Construction", photo: photos.lakeHomeRear },
  { to: "/remodeling", title: "Additions & Remodeling", photo: photos.livingBeams },
  { to: "/remodeling", title: "Bathroom Remodeling", photo: photos.bathroom },
  { to: "/decks", title: "Decks", photo: photos.deckLake },
  { to: "/general-contracting", title: "Painting & Carpentry", photo: photos.portico },
] as const;

const steps = [
  { t: "Conversation", d: "You tell us about the property, the problem or the idea. We listen first." },
  { t: "Site visit & estimate", d: "We look at the work in person and put together a clear estimate of scope." },
  { t: "Planning", d: "Materials, schedule and details are agreed before work begins." },
  { t: "Craftsmanship", d: "The work is carried out with care for your home and finished with attention." },
];

export default function Home({
  heroBanner,
  ourApproach,
  roofingExpertise,
  featuredRoofing,
  propertyDamage,
  featuredRestoration,
  whySanSouci,
  beyondTheRoof,
  selectedWork,
  howProjectsWork,
}: {
  heroBanner?: HeroBannerData | null;
  ourApproach?: OurApproachData | null;
  roofingExpertise?: RoofingExpertiseData | null;
  featuredRoofing?: FeaturedRoofingItem[] | null;
  propertyDamage?: PropertyDamageData | null;
  featuredRestoration?: PropertyDamageService[] | null;
  whySanSouci?: WhySanSouciData | null;
  beyondTheRoof?: BeyondTheRoofData | null;
  selectedWork?: SelectedWorkData | null;
  howProjectsWork?: HowProjectsWorkData | null;
}) {
  return (
    <>
      <Head>
        <SeoHead
          title="Roofing Contractor & General Contracting"
          description="San Souci Roofing & General Contracting — cedar shake, architectural asphalt and copper roofing, plus siding, remodeling, decks and new construction. Request an estimate."
        />
        <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLd) }} />
      </Head>
      {heroBanner?.content ? (
        <CmsPageHero hero={heroBanner} />
      ) : (
        <PageHero upper eyebrow="San Souci Roofing & General Contracting" lines={["Roofing Built on Craftsmanship.", "General Contracting Built on Trust."]} intro="We bring specialized roofing and exterior home improvements together with remodeling, new construction, and custom carpentry." photo={{ src: "/images/construction/barn-lake-home-hero.webp", alt: "Gambrel-roof lake home with vertical wood siding, standing-seam metal roof and cable-rail decks", w: 1920, h: 1440, category: "construction", original: "hero-upload.jpeg" }}>
          <CtaLink variant="light" />
          <Link href="/our-work" className="inline-flex items-center gap-2 border border-ink-foreground/40 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors hover:bg-ink-foreground hover:text-ink">Explore Our Work</Link>
        </PageHero>
      )}

      {/* Brand introduction */}
      {ourApproach?.left_content || ourApproach?.right_content || (ourApproach?.attributes?.length ?? 0) > 0 ? (
        <CmsOurApproach section={ourApproach!} />
      ) : (
        <section className="mx-auto grid max-w-7xl gap-12 px-5 py-24 sm:px-8 md:grid-cols-[1fr_1.1fr] md:py-36">
          <div>
            <Reveal className="mb-10 w-64 text-center">
              <img src="/logo/san-souci-logo.png" alt="San Souci Roofing & General Contracting" width={832} height={551} className="h-auto w-full" />
              <p className="mt-5 border-t border-border pt-4 text-[0.65rem] font-semibold uppercase tracking-[0.2em] text-muted-foreground">30 Years of Experience</p>
            </Reveal>
            <Reveal as="p" className="eyebrow text-accent">Our approach</Reveal>
            <Lines lines={["Your property matters.", "Your project deserves", "real attention."]} className="mt-5 text-4xl leading-[1.05] sm:text-5xl md:text-6xl" />
          </div>
          <Reveal delay={200} className="self-end space-y-6 text-lg leading-relaxed text-muted-foreground">
            <ul className="space-y-3 text-base font-semibold text-foreground">
              {["ROOFING", "SIDING", "NEW CONSTRUCTION", "ADDITIONS", "DECKS"].map((service) => <li key={service} className="flex items-center gap-4"><span className="size-1.5 shrink-0 bg-accent" />{service}</li>)}
            </ul>
            <p>Our team brings craftsmanship, care, and attention to every project.</p>
            <Link href="/about" className="link-underline inline-block text-sm font-semibold uppercase tracking-[0.18em] text-foreground">About San Souci</Link>
          </Reveal>
        </section>
      )}

      {/* Roofing showcase */}
      {roofingExpertise?.content ? (
        <CmsRoofingExpertise section={roofingExpertise} items={featuredRoofing ?? []} />
      ) : (
        <section className="bg-ink text-ink-foreground">
          <div className="mx-auto max-w-7xl px-5 py-24 sm:px-8 md:py-32">
            <div className="flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
              <SectionHead light eyebrow="Roofing expertise" lines={["Roofing for", "every kind of home."]} intro="From everyday asphalt shingle roofs to cedar shake and copper details, we help you find the right approach for your property." />
              <Reveal><CtaLink to="/roofing" variant="light">Explore roofing</CtaLink></Reveal>
            </div>
            <div className="mt-16 grid gap-6 md:grid-cols-3">
              {specialties.map((s, i) => (
                <Link key={s.id} href={`/roofing#${s.id}`} className="group block">
                  <MaskImage src={s.photo.src} alt={s.photo.alt} w={s.photo.w} h={s.photo.h} delay={i * 120} className="img-zoom aspect-[4/3]" />
                  <Reveal delay={i * 120 + 200} className="mt-6">
                    <div className="flex items-baseline justify-between border-t border-ink-foreground/20 pt-5">
                      <h3 className="text-3xl">{s.title}</h3>
                      <span className="font-serif text-lg text-ink-foreground/50">{s.n}</span>
                    </div>
                    <p className="mt-3 text-sm leading-relaxed text-ink-foreground/70">{s.text}</p>
                    <span className="mt-4 inline-flex items-center gap-1 text-xs font-semibold uppercase tracking-[0.18em] text-ink-foreground/90">Learn more <ArrowUpRight className="size-4 transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5" /></span>
                  </Reveal>
                </Link>
              ))}
            </div>
          </div>
        </section>
      )}

      {propertyDamage?.content || (featuredRestoration?.length ?? 0) > 0 ? (
        <CmsPropertyDamage
          section={propertyDamage ?? { content: "", disclaimer: "" }}
          items={featuredRestoration ?? []}
        />
      ) : (
        <section className="bg-secondary/50">
          <div className="mx-auto max-w-7xl px-5 py-20 sm:px-8 md:py-28">
            <SectionHead eyebrow="Property damage & restoration" lines={["Roofing, Property Damage", "& Restoration Services"]} intro="Tell us what happened to your property. We’ll discuss the damage, the work needed, and the next steps." />
            <div className="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
              {[
                ["Insurance Claims Assistance", "Help documenting property damage and proposed repair work for your insurer."],
                ["Water Damage Services", "Roof leaks, affected finishes, and the repairs needed around them."],
                ["Mold-Related Services", "Discuss moisture concerns and visible mold so we can clarify the appropriate scope."],
                ["Fire Damage Services", "Tell us about fire-related damage and ask which repair work we can undertake."],
              ].map(([title, text]) => <Link key={title} href="/restoration" className="group border-t border-border pt-5"><h3 className="text-2xl">{title}</h3><p className="mt-4 text-sm leading-relaxed text-muted-foreground">{text}</p><ArrowUpRight className="mt-5 size-5 transition-transform group-hover:translate-x-1" /></Link>)}
            </div>
            <p className="mt-10 max-w-2xl text-sm text-muted-foreground">Claim decisions are made by your insurer. We do not act as insurance adjusters or guarantee approval.</p>
          </div>
        </section>
      )}

      {/* Why San Souci */}
      {whySanSouci?.content || (whySanSouci?.attributes?.length ?? 0) > 0 ? (
        <CmsWhySanSouci section={whySanSouci!} />
      ) : (
        <section className="mx-auto max-w-7xl px-5 py-24 sm:px-8 md:py-36">
          <div className="grid gap-14 md:grid-cols-2 md:items-center">
            <MaskImage src={photos.copperCap.src} alt={photos.copperCap.alt} w={photos.copperCap.w} h={photos.copperCap.h} className="aspect-[4/5] md:order-2" />
            <div>
              <SectionHead eyebrow="Why San Souci" lines={["The right approach", "for your property."]} />
              <ul className="mt-12 space-y-8">
                {[
                  ["Roofing-first expertise", "Specialized experience in cedar shake, architectural asphalt and copper work — the details that set a roof apart."],
                  ["One contractor, broader capability", "Siding, carpentry, remodeling and new construction handled by the same team that understands the roof above it."],
                  ["Clear communication", "Straightforward conversations about scope, materials and next steps — without pressure."],
                  ["Respect for your property", "We treat your home with the care we'd expect for our own."],
                ].map(([t, d], i) => (
                  <Reveal key={t} delay={i * 90}>
                    <li className="grid grid-cols-[auto_1fr] gap-5 border-t border-border pt-6">
                      <span className="font-serif text-xl text-accent">0{i + 1}</span>
                      <div><h3 className="text-2xl">{t}</h3><p className="mt-2 text-muted-foreground">{d}</p></div>
                    </li>
                  </Reveal>
                ))}
              </ul>
            </div>
          </div>
        </section>
      )}

      {/* Additional services */}
      {beyondTheRoof?.content || (beyondTheRoof?.attributes?.length ?? 0) > 0 ? (
        <CmsBeyondTheRoof section={beyondTheRoof!} />
      ) : (
        <section className="bg-secondary/60">
          <div className="mx-auto max-w-7xl px-5 py-24 sm:px-8 md:py-32">
            <SectionHead eyebrow="Beyond the roof" lines={["From the roof above you", "to the spaces around you."]} intro="General contracting, remodeling, and exterior improvements bring the rest of your project together." />
            <div className="mt-14 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
              {services.map((s, i) => (
                <Link key={s.title} href={s.to} className="group block">
                  <MaskImage src={s.photo.src} alt={s.photo.alt} w={s.photo.w} h={s.photo.h} delay={(i % 3) * 100} className="img-zoom aspect-[4/3]" />
                  <div className="mt-4 flex items-center justify-between">
                    <h3 className="text-2xl">{s.title}</h3>
                    <ArrowUpRight className="size-5 transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" />
                  </div>
                </Link>
              ))}
            </div>
            <Reveal className="mt-14 flex flex-wrap gap-x-8 gap-y-3 border-t border-border pt-8 text-sm">
              <span className="eyebrow text-muted-foreground">Also</span>
              <Link href="/restoration" className="link-underline">Water damage & mold-related services</Link>
              <Link href="/restoration" className="link-underline">Insurance claims assistance</Link>
              <Link href="/snow-removal" className="link-underline">Residential & commercial snow removal</Link>
            </Reveal>
          </div>
        </section>
      )}

      {/* Selected work */}
      {selectedWork?.content || (selectedWork?.attributes?.length ?? 0) > 0 ? (
        <CmsSelectedWork section={selectedWork!} />
      ) : (
        <section className="mx-auto max-w-7xl px-5 py-24 sm:px-8 md:py-36">
          <div className="flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
            <SectionHead eyebrow="Selected work" lines={["A Selection of", "San Souci Projects"]} intro="Explore our roofing, general contracting, remodeling, and exterior projects." />
            <Reveal><CtaLink to="/our-work" variant="outline">View the full gallery</CtaLink></Reveal>
          </div>
          <div className="mt-14"><PhotoGrid items={[photos.asphaltBrick, photos.cedarCupola, photos.portico, photos.bathroom, photos.rearDeck]} /></div>

          <Reveal className="mt-12 border-t border-border pt-8">
            <p className="eyebrow text-accent">San Souci — a name inspired by peace of mind</p>
            <Lines lines={["WITHOUT CARE"]} className="mt-6 text-5xl leading-none text-foreground sm:text-7xl md:text-8xl" />
            <p className="mt-4 max-w-2xl leading-relaxed text-muted-foreground">The French expression “sans souci” means “without worry.” For us, that idea starts with listening, explaining the work clearly, and respecting your home.</p>
          </Reveal>
        </section>
      )}

      {/* Process */}
      {howProjectsWork?.content || (howProjectsWork?.attributes?.length ?? 0) > 0 ? (
        <CmsHowProjectsWork section={howProjectsWork!} />
      ) : (
        <section className="bg-navy text-navy-foreground">
          <div className="mx-auto max-w-7xl px-5 py-24 sm:px-8 md:py-32">
            <SectionHead light eyebrow="How projects work" lines={["Thoughtful work.", "Professional execution."]} />
            <ol className="mt-16 grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
              {steps.map((s, i) => (
                <Reveal key={s.t} delay={i * 120}>
                  <li className="border-t border-navy-foreground/30 pt-6">
                    <span className="font-serif text-5xl text-navy-foreground/40">{i + 1}</span>
                    <h3 className="mt-4 text-2xl">{s.t}</h3>
                    <p className="mt-3 text-sm leading-relaxed text-navy-foreground/75">{s.d}</p>
                  </li>
                </Reveal>
              ))}
            </ol>
          </div>
        </section>
      )}

      <CtaBand />
    </>
  );
}
