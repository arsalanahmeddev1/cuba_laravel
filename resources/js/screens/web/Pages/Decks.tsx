import { Head } from "@inertiajs/react";
import { SeoHead } from "@/lib/seo";
import { photos } from "@/data/photos";
import { ServicePage } from "@/components/site/ServicePage";

export default function Decks() {
  return (
    <>
      <Head>
        <SeoHead
          title="Deck Construction"
          description="Custom decks, porches and cable-rail outdoor living spaces built by San Souci Roofing & General Contracting."
        />
      </Head>
      <ServicePage
        eyebrow="Decks"
        lines={["Outdoor spaces,", "built to be used."]}
        intro="Decks and porches that extend your living space outdoors — framed solidly, detailed cleanly and designed around the view."
        hero={photos.rearDeck}
        blocks={[
          {
            title: "Deck construction",
            lines: ["Clean details", "at every corner."],
            text: "Mitred posts, tight cable railing and well-planned framing are what make a deck look and feel finished.",
            photo: photos.deckPost,
            points: ["Composite and wood decking", "Cable and traditional railings", "Multi-level decks and stairs"],
          },
          {
            title: "Porches",
            lines: ["A front porch", "with presence."],
            text: "Covered porches with columns, railings and trim that suit the style of the house.",
            photo: photos.porch,
          },
        ]}
        gallery={[
          photos.rearDeck,
          photos.deckLake,
          photos.deckCorner,
          photos.deckPostCorner,
          photos.porch,
          photos.lakeHomeSide,
          photos.deckAdditionProgress,
        ]}
      />
    </>
  );
}