import { useEffect, useState } from "react";

// Brand intro: rendered in the server HTML so it covers the first paint, then fades once the page is ready.
export function BrandLoader() {
  const [done, setDone] = useState(false);
  useEffect(() => {
    const reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const seen = sessionStorage.getItem("ss-intro") === "1";
    const min = reduce || seen ? 250 : 1900;
    const start = performance.now();
    const finish = () => {
      const wait = Math.max(0, min - (performance.now() - start));
      window.setTimeout(() => setDone(true), wait);
    };
    sessionStorage.setItem("ss-intro", "1");
    if (document.readyState === "complete") finish();
    else window.addEventListener("load", finish, { once: true });
    const cap = window.setTimeout(() => setDone(true), 3500);
    return () => { window.removeEventListener("load", finish); window.clearTimeout(cap); };
  }, []);
  return (
    <div className={`loader ${done ? "is-done" : ""}`} aria-hidden="true">
      <div className="flex flex-col items-center gap-6 px-6 text-center">
        <img
          src="/logo/san-souci-logo.png"
          alt="San Souci Roofing & General Contracting"
          width={832}
          height={551}
          className="loader-mark h-auto max-w-[min(62vw,280px)]"
        />
      </div>
    </div>
  );
}
