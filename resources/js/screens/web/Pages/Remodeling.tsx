import { Head } from "@inertiajs/react";
import { SeoHead } from "@/lib/seo";
import { photos } from "@/data/photos";
import { ServicePage } from "@/components/site/ServicePage";

export default function Remodeling() {
  return (
    <>
      <Head>
        <SeoHead
          title="Remodeling, Additions & Bathroom Remodeling"
          description="Home additions, kitchen and bathroom remodeling, interior trim and painting from San Souci Roofing & General Contracting."
        />
      </Head>
      <ServicePage
        eyebrow="Remodeling & Additions"
        lines={["Built with care.", "Finished with attention."]}
        intro="Additions that feel like they were always part of the house, and remodels that make everyday spaces work better."
        hero={photos.livingBeams}
        blocks={[
          {
            title: "Additions",
            lines: ["More room,", "same character."],
            text: "From sunrooms to two-story additions, we plan the structure, roofline and exterior so the new space ties naturally into the existing home.",
            photo: photos.sunroom,
            points: ["Sunrooms and living space", "Garage and second-story additions", "Rooflines matched to the existing home"],
          },
          {
            title: "Bathroom remodeling",
            lines: ["A calm, well-made", "bathroom."],
            text: "Bathrooms reward careful planning. We handle layout, fixtures, tile and finishes with the precision these small, hard-working rooms need.",
            photo: photos.bathroom,
          },
          {
            title: "Interior remodeling",
            lines: ["Spaces that work", "for how you live."],
            text: "We work on kitchens, bathrooms, bonus rooms, staircases, and open living spaces. Custom carpentry, interior trim, and painting help bring the finished spaces together.",
            photo: photos.bonusRoom,
          },
        ]}
        gallery={[
          photos.commercialPrep,
          photos.commercialWork,
          photos.commercialCounter,
          photos.commercialDining,
          photos.additionSheathing,
          photos.garageStart,
          photos.staircase,
          photos.landing,
          photos.bonusRoom,
          photos.frontDoor,
          photos.portico,
        ]}
      />
    </>
  );
}