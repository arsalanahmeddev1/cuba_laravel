const siteName = "San Souci Roofing & General Contracting";

export function pageTitle(title: string) {
  return `${title} | ${siteName}`;
}

/** Meta tags for Inertia `<Head>` — pass as children of Head. */
export function SeoHead({ title, description }: { title: string; description: string }) {
  const full = pageTitle(title);
  return (
    <>
      <title>{full}</title>
      <meta name="description" content={description} />
      <meta property="og:title" content={full} />
      <meta property="og:description" content={description} />
      <meta property="og:type" content="website" />
      <meta name="twitter:card" content="summary_large_image" />
    </>
  );
}

/** @deprecated TanStack `pageHead` shape — use SeoHead in pages instead */
export function pageHead(title: string, description: string) {
  const full = pageTitle(title);
  return {
    meta: [
      { title: full },
      { name: "description", content: description },
      { property: "og:title", content: full },
      { property: "og:description", content: description },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary_large_image" },
    ],
  };
}