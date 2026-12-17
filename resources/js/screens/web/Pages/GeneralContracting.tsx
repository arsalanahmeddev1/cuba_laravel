import { Head, Link } from "@inertiajs/react";
import { SeoHead } from "@/lib/seo";
import { ArrowUpRight } from "lucide-react";
import { photos } from "@/data/photos";
import { ServicePage } from "@/components/site/ServicePage";
import { MaskImage } from "@/components/site/Reveal";

const cards = [
  { to: "/new-construction", t: "New Construction", ph: photos.lakeHomeRear },
  { to: "/remodeling", t: "Additions", ph: photos.sunroom },
  { to: "/remodeling", t: "Remodeling", ph: photos.livingBeams },
  { to: "/remodeling", t: "Bathroom Remodeling", ph: photos.bathroom },
  { to: "/decks", t: "Deck Construction", ph: photos.deckLake },
  { to: "/general-contracting", t: "Custom Carpentry & Millwork", ph: photos.portico },
] as const;

export default function GeneralContracting() {
  return (
    <>
      <Head>
        <SeoHead
          title="General Contracting"
          description="General contracting from San Souci: new construction, remodeling, kitchens, bathrooms, millwork, finish carpentry and painting."
        />
      </Head>
      <ServicePage
        eyebrow="General Contracting"
        lines={["Roofing expertise", "with a broader vision."]}
        intro="Beyond the roof, we handle general contracting, new construction, remodeling, and exterior improvements. Our custom carpentry background carries through millwork, interior trim, kitchens, bathrooms, and painting."
        hero={photos.lakeHomeWall}
        extra={
          <section className="mx-auto max-w-7xl px-5 py-24 sm:px-8">
            <div className="grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
              {cards.map((c, i) => (
                <Link key={c.t} href={c.to} className="group block">
                  <MaskImage
                    src={c.ph.src}
                    alt={c.ph.alt}
                    w={c.ph.w}
                    h={c.ph.h}
                    delay={(i % 3) * 100}
                    className="img-zoom aspect-[4/3]"
                  />
                  <div className="mt-4 flex items-center justify-between">
                    <h3 className="text-2xl">{c.t}</h3>
                    <ArrowUpRight className="size-5 transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5" />
                  </div>
                </Link>
              ))}
            </div>
          </section>
        }

        
        blocks={[
          {
            title: "Painting",
            lines: ["Prepared properly,", "finished cleanly."],
            text: "Good painting starts with preparation: protecting floors and furnishings, repairing surfaces and working methodically room by room.",
            photo: photos.sageRoom,
            points: ["Interior painting", "Surface preparation and protection", "Clean, consistent finishes"],
          },
          {
            title: "Millwork & high-end finish carpentry",
            lines: ["Doors, entries", "and fine details."],
            text: "We take on custom carpentry, millwork, entries, staircases, and interior trim. From kitchen and bathroom woodwork to exterior details, we focus on finishes that belong to the home.",
            photo: photos.portico,
          },
        ]}
        gallery={[
          photos.commercialCounter,
          photos.commercialDining,
          photos.sageLiving,
          photos.sageReading,
          photos.paintPrep,
          photos.office,
          photos.sittingRoom,
          photos.frontDoor,
          photos.paintFinish,
          photos.paintSupplies,
        ]}
        galleryTitle="Painting & carpentry"
      />
    </>
  );
}