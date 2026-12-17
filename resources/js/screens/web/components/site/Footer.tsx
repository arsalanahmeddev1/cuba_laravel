import { Link, usePage } from "@inertiajs/react";
import { serviceLinks as fallbackServiceLinks } from "./Header";

const h = "eyebrow mb-5 text-ink-foreground/60";
const a = "link-underline text-sm text-ink-foreground/85 hover:text-ink-foreground";

type NavLink = { to: string; label: string };

type SiteLayoutProps = {
  siteName?: string;
  footerLogo?: string | null;
  footerParagraph?: string;
  footerParentLine?: string;
  footerContactText?: string;
  footerButtonLabel?: string;
  footerButtonUrl?: string;
  footerMenu?: NavLink[];
};

const fallbackFooterMenu: NavLink[] = [
  { to: "/roofing", label: "Roofing" },
  { to: "/roofing#cedar-shake", label: "Cedar Shake Roofing" },
  { to: "/roofing#asphalt", label: "Architectural Asphalt Roofing" },
  { to: "/roofing#copper", label: "Copper Roofing" },
  { to: "/roofing#flashing", label: "Custom Flashing" },
];

export function SiteFooter() {
  const { serviceLinks, estimateCta, siteLayout } = usePage<{
    serviceLinks?: NavLink[];
    estimateCta?: { buttonLabel?: string; buttonUrl?: string };
    siteLayout?: SiteLayoutProps;
  }>().props;

  const links = serviceLinks?.length ? serviceLinks : fallbackServiceLinks;
  const footerMenu = siteLayout?.footerMenu?.length ? siteLayout.footerMenu : fallbackFooterMenu;
  const siteName = siteLayout?.siteName || "San Souci Roofing & General Contracting";
  const paragraph =
    siteLayout?.footerParagraph ||
    "Roofing-led general contracting — cedar shake, architectural asphalt and copper roofing, alongside the exterior, remodeling and construction work around it.";
  const parentLine =
    siteLayout?.footerParentLine || "A division of San Souci Custom Carpentry & Snow Removal Inc.";
  const contactText =
    siteLayout?.footerContactText ||
    "Tell us about your property and project — we'll follow up to talk through the next step.";
  const estimateLabel =
    siteLayout?.footerButtonLabel || estimateCta?.buttonLabel || "Request an Estimate";
  const estimateUrl = siteLayout?.footerButtonUrl || estimateCta?.buttonUrl || "/contact";
  const footerLogo = siteLayout?.footerLogo || null;

  return (
    <footer className="bg-ink text-ink-foreground">
      <div className="mx-auto grid max-w-7xl gap-12 px-5 py-20 sm:px-8 md:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1.1fr]">
        <div>
          {footerLogo ? (
            <img src={footerLogo} alt={siteName} className="mb-5 h-14 w-auto max-w-[220px] object-contain" />
          ) : null}
          <p className="max-w-xs text-sm leading-relaxed text-ink-foreground/75">{paragraph}</p>
          <p className="mt-4 text-xs text-ink-foreground/50">{parentLine}</p>
        </div>
        <div>
          <p className={h}>Roofing</p>
          <ul className="space-y-3">
            {footerMenu.map((item) => (
              <li key={`${item.to}-${item.label}`}>
                <Link href={item.to} className={a}>
                  {item.label}
                </Link>
              </li>
            ))}
          </ul>
        </div>
        <div>
          <p className={h}>Services</p>
          <ul className="space-y-3">
            {links.map((s) => (
              <li key={s.to}>
                <Link href={s.to} className={a}>
                  {s.label}
                </Link>
              </li>
            ))}
          </ul>
        </div>
        <div>
          <p className={h}>Get in touch</p>
          <p className="text-sm leading-relaxed text-ink-foreground/80">{contactText}</p>
          <Link
            href={estimateUrl}
            className="mt-6 inline-flex bg-accent px-6 py-3.5 text-xs font-semibold uppercase tracking-[0.18em] text-accent-foreground transition-opacity hover:opacity-90"
          >
            {estimateLabel}
          </Link>
          <ul className="mt-8 space-y-3">
            <li>
              <Link href="/our-work" className={a}>
                Our Work
              </Link>
            </li>
            <li>
              <Link href="/about" className={a}>
                About
              </Link>
            </li>
          </ul>
        </div>
      </div>
      <div className="border-t border-ink-foreground/10">
        <div className="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-6 text-xs text-ink-foreground/55 sm:flex-row sm:items-center sm:justify-between sm:px-8">
          <p>
            © {new Date().getFullYear()} {siteName}. All rights reserved.
          </p>
          <Link href="/privacy" className="link-underline">
            Privacy
          </Link>
        </div>
      </div>
    </footer>
  );
}
