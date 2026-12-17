import { Head } from "@inertiajs/react";
import { SeoHead } from "@/lib/seo";

const sections: [string, string[]][] = [
  ["Information we collect", ["When you submit an estimate request, we collect the details you provide: your name, email address, phone number (optional), the service you're interested in, your project location (optional), your preferred contact method and your project description.", "Like most websites, our hosting provider may record basic technical information such as browser type and pages visited."]],
  ["How we use it", ["We use the information you send only to respond to your inquiry, prepare estimates and communicate with you about your project."]],
  ["Sharing", ["We do not sell your information. We share it only with service providers that help us run this website and store inquiries, or where required by law."]],
  ["Storage and security", ["Inquiries are stored with our website provider using access controls designed to keep them private. No method of transmission or storage is completely secure, but we take reasonable steps to protect your information."]],
  ["Your choices", ["You may ask us to update or delete the information you submitted by contacting us through the estimate form."]],
  ["Changes", ["We may update this policy from time to time. The latest version will always be on this page."]],
];

export default function Privacy() {
  return (
    <>
      <Head><SeoHead title={"Privacy Policy"} description={"How San Souci Roofing & General Contracting handles information submitted through this website."} /></Head>
      <article className="mx-auto max-w-3xl px-5 py-20 sm:px-8 md:py-28">
      <p className="eyebrow text-accent">Legal</p>
      <h1 className="mt-4 text-5xl sm:text-6xl">Privacy Policy</h1>
      <p className="mt-6 text-muted-foreground">This policy explains how San Souci Roofing & General Contracting, a division of San Souci Custom Carpentry & Snow Removal Inc., handles information submitted through this website.</p>
      {sections.map(([h, ps]) => (
        <section key={h} className="mt-12 border-t border-border pt-8">
          <h2 className="text-3xl">{h}</h2>
          {ps.map((p) => <p key={p} className="mt-4 leading-relaxed text-muted-foreground">{p}</p>)}
        </section>
      ))}
    </article>
    </>
  );
}
