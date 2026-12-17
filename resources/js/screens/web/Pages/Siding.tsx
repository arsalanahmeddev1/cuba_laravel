import { Head } from "@inertiajs/react";
import { SeoHead } from "@/lib/seo";
import { photos } from "@/data/photos";
import { ServicePage } from "@/components/site/ServicePage";

export default function Siding() {
  return (
    <>
      <Head>
        <SeoHead
          title="Siding Contractor"
          description="Siding installation and exterior improvements from San Souci Roofing & General Contracting. Request an estimate."
        />
      </Head>
      <ServicePage
        eyebrow="Siding"
        lines={["An exterior that", "looks cared for."]}
        intro="Siding shapes how a home presents itself and how well it stands up to the weather. We approach it with the same care as the roof above it."
        hero={photos.sidingColonial}
        blocks={[
          {
            title: "Siding installation",
            lines: ["Clean lines,", "careful finishes."],
            text: "From full replacements to sections that need attention, we install siding with attention to trim, corners and the transitions around windows and doors — the details that make an exterior look finished.",
            photo: photos.coveredPatio,
            points: [
              "Full siding replacement",
              "Trim, corners and window surrounds",
              "Coordinated with roofing work when needed",
            ],
          },
          {
            title: "Why the exterior matters",
            lines: ["Protection and", "curb appeal together."],
            text: "A well-maintained exterior helps keep moisture out of the walls and gives a home a fresh, cohesive appearance. Pairing siding with roofing work means one team is looking after the whole envelope of the house.",
            photo: photos.stoneGarage,
          },
        ]}
        gallery={[photos.sidingColonial, photos.lakeHomeFacade, photos.coveredPatio, photos.lakeHomeSide]}
      />
    </>
  );
}