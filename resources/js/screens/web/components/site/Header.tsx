import { Link, usePage } from "@inertiajs/react";
import { ChevronDown, Menu, X } from "lucide-react";
import { useEffect, useMemo, useState } from "react";
import { Button } from "@/components/ui/button";

type NavLink = { to: string; label: string };

type SiteLayoutProps = {
  siteName?: string;
  headerLogo?: string;
  headerButtonLabel?: string;
  headerButtonUrl?: string;
  headerMenu?: NavLink[];
};

const fallbackServiceLinks: NavLink[] = [
  { to: "/general-contracting", label: "General Contracting" },
  { to: "/new-construction", label: "New Construction" },
  { to: "/remodeling", label: "Remodeling" },
  { to: "/siding", label: "Siding" },
  { to: "/decks", label: "Decks" },
  { to: "/restoration", label: "Water Damage & Mold Services" },
  { to: "/snow-removal", label: "Snow Removal" },
];

const fallbackHeaderMenu: NavLink[] = [
  { to: "/", label: "Home" },
  { to: "/roofing", label: "Roofing Services" },
  { to: "#services", label: "Services" },
  { to: "/our-work", label: "Our Work" },
  { to: "/about", label: "About" },
  { to: "/contact", label: "Contact" },
];

/** @deprecated Prefer usePage().props.serviceLinks — kept for Footer import fallback. */
export const serviceLinks = fallbackServiceLinks;

const navCls = "link-underline py-1 text-[0.82rem] font-medium tracking-wide";

function isServicesItem(link: NavLink): boolean {
  return link.to === "#services" || link.label.trim().toLowerCase() === "services";
}

export function SiteHeader() {
  const [scrolled, setScrolled] = useState(false);
  const [open, setOpen] = useState(false);
  const [svc, setSvc] = useState(false);
  const page = usePage<{
    serviceLinks?: NavLink[];
    estimateCta?: { buttonLabel?: string; buttonUrl?: string };
    siteLayout?: SiteLayoutProps;
  }>();
  const path = page.url.split("?")[0];
  const layout = page.props.siteLayout;
  const links = page.props.serviceLinks?.length ? page.props.serviceLinks : fallbackServiceLinks;
  const headerMenu = layout?.headerMenu?.length ? layout.headerMenu : fallbackHeaderMenu;
  const siteName = layout?.siteName || "San Souci Roofing & General Contracting";
  const logoSrc = layout?.headerLogo || "/logo/logo.png";
  const estimateLabel =
    layout?.headerButtonLabel || page.props.estimateCta?.buttonLabel || "Request an Estimate";
  const estimateUrl = layout?.headerButtonUrl || page.props.estimateCta?.buttonUrl || "/contact";

  const mobileLinks = useMemo(() => {
    const expanded: NavLink[] = [];
    for (const item of headerMenu) {
      if (isServicesItem(item)) {
        expanded.push(...links);
      } else {
        expanded.push(item);
      }
    }
    return expanded;
  }, [headerMenu, links]);

  const navLinkProps = (href: string) => {
    const active = path === href;
    return {
      href,
      "aria-current": active ? ("page" as const) : undefined,
      className: navCls,
    };
  };

  useEffect(() => {
    setOpen(false);
    setSvc(false);
  }, [path]);
  useEffect(() => {
    const on = () => setScrolled(window.scrollY > 24);
    on();
    window.addEventListener("scroll", on, { passive: true });
    return () => window.removeEventListener("scroll", on);
  }, []);
  useEffect(() => {
    document.body.style.overflow = open ? "hidden" : "";
    const close = (event: KeyboardEvent) => {
      if (event.key === "Escape") setOpen(false);
    };
    window.addEventListener("keydown", close);
    return () => {
      document.body.style.overflow = "";
      window.removeEventListener("keydown", close);
    };
  }, [open]);

  return (
    <>
      <header
        className={`sticky top-0 z-50 border-b transition-all duration-500 ${scrolled ? "border-border bg-background/90 backdrop-blur-md" : "border-transparent bg-background"}`}
      >
        <div
          className={`mx-auto flex max-w-7xl items-center justify-between gap-6 px-5 transition-all duration-500 sm:px-8 ${scrolled ? "h-20" : "h-24"}`}
        >
          <Link href="/" className="flex min-w-0 items-center" aria-label={`${siteName} — home`}>
            <img
              src={logoSrc}
              alt={siteName}
              width={832}
              height={551}
              className={`w-auto max-w-[min(70vw,320px)] shrink-0 object-contain transition-all duration-500 ${scrolled ? "h-[4.25rem] sm:h-[4.75rem]" : "h-[5rem] sm:h-[5.75rem]"}`}
            />
          </Link>

          <nav aria-label="Main" className="hidden items-center gap-7 lg:flex">
            {headerMenu.map((item) => {
              if (isServicesItem(item)) {
                return (
                  <div
                    key={`svc-${item.label}`}
                    className="relative"
                    onMouseEnter={() => setSvc(true)}
                    onMouseLeave={() => setSvc(false)}
                  >
                    <Button
                      variant="ghost"
                      type="button"
                      className={`${navCls} h-auto rounded-none bg-transparent px-0 hover:bg-transparent inline-flex items-center gap-1`}
                      aria-expanded={svc}
                      aria-haspopup="true"
                      onClick={() => setSvc((v) => !v)}
                    >
                      {item.label}{" "}
                      <ChevronDown className={`size-3.5 transition-transform duration-300 ${svc ? "rotate-180" : ""}`} />
                    </Button>
                    <div
                      className={`absolute left-1/2 top-full w-64 -translate-x-1/2 pt-4 transition-all duration-300 ${svc ? "visible translate-y-0 opacity-100" : "invisible -translate-y-1 opacity-0"}`}
                    >
                      <ul className="border border-border bg-card p-2 shadow-soft">
                        {links.map((s) => (
                          <li key={s.to}>
                            <Link href={s.to} className="block px-4 py-2.5 text-sm transition-colors hover:bg-muted">
                              {s.label}
                            </Link>
                          </li>
                        ))}
                      </ul>
                    </div>
                  </div>
                );
              }

              return (
                <Link key={`${item.to}-${item.label}`} {...navLinkProps(item.to)}>
                  {item.label}
                </Link>
              );
            })}
          </nav>

          <div className="flex items-center gap-2">
            <Link
              href={estimateUrl}
              className="hidden items-center bg-primary px-5 py-3 text-xs font-semibold uppercase tracking-[0.18em] text-primary-foreground transition-colors hover:bg-accent sm:inline-flex"
            >
              {estimateLabel}
            </Link>
            <Button
              variant="ghost"
              type="button"
              className="grid size-11 place-items-center lg:hidden"
              aria-label={open ? "Close menu" : "Open menu"}
              aria-expanded={open}
              onClick={() => setOpen((v) => !v)}
            >
              {open ? <X className="size-6" /> : <Menu className="size-6" />}
            </Button>
          </div>
        </div>
      </header>

      <div
        className={`fixed inset-x-0 bottom-0 top-[inherit] z-40 overflow-y-auto bg-background transition-all duration-500 lg:hidden ${open ? "visible opacity-100" : "invisible opacity-0"}`}
        style={{ top: scrolled ? 80 : 96 }}
      >
        <nav aria-label="Mobile" className="flex flex-col px-6 pb-8 pt-3">
          {mobileLinks.map((link) => (
            <Link key={`${link.to}-${link.label}`} href={link.to} className="border-b border-border py-3 font-serif text-2xl leading-tight">
              {link.label}
            </Link>
          ))}
          <Link
            href={estimateUrl}
            className="mt-6 bg-primary px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.2em] text-primary-foreground"
          >
            {estimateLabel}
          </Link>
        </nav>
      </div>
    </>
  );
}
