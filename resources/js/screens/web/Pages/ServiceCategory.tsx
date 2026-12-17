import { Head, Link } from "@inertiajs/react";
import { ArrowUpRight } from "lucide-react";
import { SeoHead } from "@/lib/seo";
import { ServicePage } from "@/components/site/ServicePage";
import { MaskImage } from "@/components/site/Reveal";

type Photo = { src: string; w: number; h: number; alt: string };

type Block = {
  title: string;
  lines: string[];
  text: string;
  points?: string[];
  photo?: Photo;
};

type Related = {
  to: string;
  t: string;
  ph?: Photo;
};

type CmsHero = {
  template: string;
  media_type: string;
  media_path: string | null;
  content: string;
};

type Props = {
  metaTitle: string;
  metaDescription: string;
  eyebrow: string;
  lines: string[];
  intro: string;
  hero?: Photo | null;
  cmsHero?: CmsHero | null;
  blocks: Block[];
  related?: Related[];
  gallery?: Photo[];
  galleryTitle?: string;
};

export default function ServiceCategory({
  metaTitle,
  metaDescription,
  eyebrow,
  lines,
  intro,
  hero,
  cmsHero = null,
  blocks,
  related = [],
  gallery = [],
  galleryTitle = "From our projects",
}: Props) {
  return (
    <>
      <Head>
        <SeoHead title={metaTitle || eyebrow} description={metaDescription || intro} />
      </Head>
      <ServicePage
        eyebrow={eyebrow}
        lines={lines}
        intro={intro}
        {...(hero ? { hero } : {})}
        {...(cmsHero?.content ? { cmsHero } : {})}
        blocks={blocks.map((b) => ({
          title: b.title,
          lines: b.lines,
          text: b.text,
          ...(b.points ? { points: b.points } : {}),
          ...(b.photo ? { photo: b.photo } : {}),
        }))}
        extra={
          related.length > 0 ? (
            <section className="mx-auto max-w-7xl px-5 py-24 sm:px-8">
              <div className="grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                {related.map((c, i) => (
                  <Link key={`${c.t}-${c.to}`} href={c.to} className="group block">
                    {c.ph ? (
                      <MaskImage
                        src={c.ph.src}
                        alt={c.ph.alt}
                        w={c.ph.w}
                        h={c.ph.h}
                        delay={(i % 3) * 100}
                        className="img-zoom aspect-[4/3]"
                      />
                    ) : null}
                    <div className="mt-4 flex items-center justify-between">
                      <h3 className="text-2xl">{c.t}</h3>
                      <ArrowUpRight className="size-5 transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5" />
                    </div>
                  </Link>
                ))}
              </div>
            </section>
          ) : undefined
        }
        gallery={gallery.length > 0 ? gallery : undefined}
        galleryTitle={galleryTitle}
      />
    </>
  );
}
