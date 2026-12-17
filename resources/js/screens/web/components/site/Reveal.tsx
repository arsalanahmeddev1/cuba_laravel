import { useEffect, useRef, type CSSProperties, type ReactNode } from "react";

// One shared observer; each component registers itself after it has hydrated, so React never
// sees the .is-in class during hydration.
let io: IntersectionObserver | null = null;
function observe(el: Element) {
  if (!("IntersectionObserver" in window)) { el.classList.add("is-in"); return () => {}; }
  io ??= new IntersectionObserver((entries) => {
    for (const en of entries) if (en.isIntersecting) { en.target.classList.add("is-in"); io?.unobserve(en.target); }
  }, { rootMargin: "0px 0px -8% 0px", threshold: 0.08 });
  io.observe(el);
  return () => io?.unobserve(el);
}

function useReveal<T extends HTMLElement>() {
  const ref = useRef<T>(null);
  useEffect(() => (ref.current ? observe(ref.current) : undefined), []);
  return ref;
}

export function Lines({ lines, className, as: Tag = "h2", delay = 0 }: { lines: string[]; className?: string; as?: "h1" | "h2" | "h3"; delay?: number }) {
  const ref = useReveal<HTMLHeadingElement>();
  return (
    <Tag ref={ref} className={className}>
      {lines.map((l, i) => (
        <span key={i} className="line-mask">
          <span style={{ "--d": `${delay + i * 110}ms` } as CSSProperties}>{l}</span>
        </span>
      ))}
    </Tag>
  );
}

export function Reveal({ children, className = "", delay = 0, as = "div" }: { children: ReactNode; className?: string; delay?: number; as?: "div" | "p" }) {
  const ref = useReveal<HTMLDivElement>();
  const style = { "--d": `${delay}ms` } as CSSProperties;
  if (as === "p") return <p ref={ref} className={`reveal ${className}`} style={style}>{children}</p>;
  return <div ref={ref} className={`reveal ${className}`} style={style}>{children}</div>;
}

export function MaskImage({ src, alt, w, h, className = "", imgClassName = "", delay = 0 }: { src: string; alt: string; w: number; h: number; className?: string; imgClassName?: string; delay?: number }) {
  const ref = useReveal<HTMLDivElement>();
  return (
    <div ref={ref} className={`reveal-mask ${className}`} style={{ "--d": `${delay}ms` } as CSSProperties}>
      <div className="mask-inner size-full overflow-hidden">
        <img src={src} alt={alt} width={w} height={h} loading="lazy" decoding="async" className={`size-full object-cover ${imgClassName}`} />
      </div>
    </div>
  );
}
