import { Head } from "@inertiajs/react";
import { SeoHead } from "@/lib/seo";
import { photos } from "@/data/photos";
import { ServicePage } from "@/components/site/ServicePage";

export default function NewConstruction() {
  return (
    <>
      <Head>
        <SeoHead
          title="New Construction"
          description="New home construction from San Souci Roofing & General Contracting — from framing to the finished roof."
        />
      </Head>
      <ServicePage
        eyebrow="New Construction"
        lines={["From the frame", "to the finished roof."]}
        intro="New construction brings every trade together. With roofing at our core, we build homes with the envelope — roof, siding and decks — treated as carefully as the interior."
        hero={photos.lakeHomeRear}
        blocks={[
          {
            title: "Building new",
            lines: ["Thoughtful work,", "start to finish."],
            text: "From site work and framing through roofing, siding and outdoor living, we keep the project organized and the details consistent.",
            photo: photos.framing,
            points: ["Framing and structure", "Roofing, siding and exterior finishes", "Decks and outdoor living spaces"],
          },
          {
            title: "Finished homes",
            lines: ["Designed for", "the setting."],
            text: "Stone, wood and metal combined with care, so a new home sits comfortably in its landscape.",
            photo: photos.lakeHomeWall,
          },
        ]}
        gallery={[
          photos.lakeHomeFacade,
          photos.lakeHomeSide,
          photos.stoneGarage,
          photos.coveredPatio,
          photos.deckAdditionProgress,
          photos.framing,
        ]}
      />
    </>
  );
}