import { Head } from "@inertiajs/react";
import { SeoHead } from "@/lib/seo";
import { ServicePage } from "@/components/site/ServicePage";

export default function SnowRemoval() {
  return (
    <>
      <Head>
        <SeoHead
          title="Snow Removal & Commercial Snow Removal"
          description="Residential and commercial snow removal from San Souci Roofing & General Contracting. Ask about seasonal service."
        />
      </Head>
      <ServicePage
        eyebrow="Snow Removal"
        lines={["Clear driveways,", "clear lots, all season."]}
        intro="Snow removal is part of the San Souci family of services — right in the parent company’s name. We look after residential driveways and commercial properties through the winter."
        blocks={[
          {
            title: "Residential snow removal",
            lines: ["Your driveway,", "taken care of."],
            text: "Let us know about your property and the kind of service you're looking for, and we'll talk through options for the season.",
            points: ["Driveways and walkways", "Seasonal arrangements", "Tell us your property details in the form"],
          },
          {
            title: "Commercial snow removal",
            lines: ["Keeping properties", "open and accessible."],
            text: "For businesses and commercial properties, share the size of the lot and what needs clearing so we can discuss a plan that fits.",
          },
        ]}
      />
    </>
  );
}