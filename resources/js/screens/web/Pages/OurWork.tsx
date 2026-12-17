import { Head, router } from "@inertiajs/react";
import { SeoHead } from "@/lib/seo";
import { CtaBand, PageHero } from "@/components/site/Blocks";
import { CmsPageHero, type HeroBannerData } from "@/components/site/CmsPageHero";
import { PhotoGrid } from "@/components/site/Gallery";
import { photos } from "@/data/photos";

type GalleryPhoto = {
  src: string;
  alt: string;
  w: number;
  h: number;
  category?: string;
};

type GalleryFilter = {
  id: string;
  label: string;
};

type StoryBlock = {
  content: string;
  photos: GalleryPhoto[];
};

export default function OurWork({
  hero,
  filters,
  category,
  photos: cmsPhotos,
  stories,
}: {
  hero?: HeroBannerData | null;
  filters?: GalleryFilter[];
  category?: string;
  photos?: GalleryPhoto[];
  stories?: StoryBlock[];
}) {
  const tabs = filters?.length
    ? filters
    : [{ id: "all", label: "All work" }];
  const valid = tabs.some((f) => f.id === category) ? (category as string) : "all";
  const items = cmsPhotos ?? [];
  const storyBlocks = stories ?? [];

  return (
    <>
      <Head>
        <SeoHead
          title="Our Work — Project Gallery"
          description="A curated gallery of San Souci projects: cedar shake, asphalt and copper roofing, siding, decks, new construction, remodeling and painting."
        />
      </Head>
      {hero?.content ? (
        <CmsPageHero hero={hero} />
      ) : (
        <PageHero
          eyebrow="Our Work"
          lines={["Craftsmanship", "you can see."]}
          intro="Explore our roofing, general contracting, remodeling, and exterior projects."
          photo={photos.lakeHomeRear}
        />
      )}
      {valid === "all" &&
        storyBlocks.map((story, index) => (
          <section key={index} className="mx-auto max-w-7xl px-5 pt-16 sm:px-8">
            {story.content ? (
              <div
                className="cms-our-work-story-head"
                dangerouslySetInnerHTML={{ __html: story.content }}
              />
            ) : null}
            {story.photos.length > 0 ? <PhotoGrid items={story.photos} sequential /> : null}
          </section>
        ))}
      <section className="mx-auto max-w-7xl px-5 py-16 sm:px-8 md:py-24">
        <div
          role="tablist"
          aria-label="Filter projects"
          className="-mx-5 mb-12 flex gap-2 overflow-x-auto px-5 pb-2 [scrollbar-width:none] sm:mx-0 sm:flex-wrap sm:px-0"
        >
          {tabs.map((f) => (
            <button
              key={f.id}
              role="tab"
              type="button"
              aria-selected={valid === f.id}
              onClick={() =>
                router.get(
                  "/our-work",
                  { category: f.id },
                  { preserveState: true, preserveScroll: true, replace: true },
                )
              }
              className={`shrink-0 border px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] transition-colors ${
                valid === f.id
                  ? "border-foreground bg-foreground text-background"
                  : "border-border hover:border-foreground"
              }`}
            >
              {f.label}
            </button>
          ))}
        </div>
        <p className="mb-6 text-sm text-muted-foreground">
          {items.length} photo{items.length === 1 ? "" : "s"}
        </p>
        <PhotoGrid key={valid} items={items} />
      </section>
      <CtaBand title={["See something you like?", "Let's talk about yours."]} />
    </>
  );
}
