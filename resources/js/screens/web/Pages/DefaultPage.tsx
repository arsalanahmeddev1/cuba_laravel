import { Head } from "@inertiajs/react";
import { SeoHead } from "@/lib/seo";
import { CmsPageHero, type HeroBannerData } from "@/components/site/CmsPageHero";

type BodyData = {
  content: string;
};

export default function DefaultPage({
  title,
  metaTitle,
  metaDescription,
  hero,
  body,
}: {
  title: string;
  slug: string;
  metaTitle?: string | null;
  metaDescription?: string | null;
  hero?: HeroBannerData | null;
  body?: BodyData | null;
}) {
  return (
    <>
      <Head>
        <SeoHead title={metaTitle || title} description={metaDescription || undefined} />
      </Head>

      {hero ? <CmsPageHero hero={{ ...hero, template: hero.template || "default" }} /> : null}

      {body?.content ? (
        <section className="bg-background">
          <div
            className="cms-page-body mx-auto max-w-3xl px-5 py-16 sm:px-8 md:py-24 [&_h2]:mt-10 [&_h2]:text-3xl [&_h3]:mt-8 [&_h3]:text-2xl [&_p]:mt-4 [&_p]:leading-relaxed [&_p]:text-muted-foreground [&_ul]:mt-4 [&_ul]:list-disc [&_ul]:space-y-2 [&_ul]:pl-5 [&_ol]:mt-4 [&_ol]:list-decimal [&_ol]:space-y-2 [&_ol]:pl-5"
            dangerouslySetInnerHTML={{ __html: body.content }}
          />
        </section>
      ) : null}
    </>
  );
}
