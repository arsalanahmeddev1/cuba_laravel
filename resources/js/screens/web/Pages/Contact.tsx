import { Head } from "@inertiajs/react";
import { SeoHead } from "@/lib/seo";
import { EstimateForm } from "@/components/site/EstimateForm";
import { Lines, Reveal } from "@/components/site/Reveal";

type ContactStep = {
  id: string;
  text: string;
};

type ContactIntro = {
  content: string;
  steps: ContactStep[];
};

export default function Contact({ intro }: { intro?: ContactIntro | null }) {
  const steps = intro?.steps?.length
    ? intro.steps
    : [
        { id: "1", text: "Send us your project details" },
        { id: "2", text: "We get in touch to learn more" },
        { id: "3", text: "We arrange a visit and an estimate" },
      ];

  return (
    <>
      <Head>
        <SeoHead
          title="Request an Estimate"
          description="Request a roofing or contracting estimate from San Souci Roofing & General Contracting. Tell us about your project."
        />
      </Head>
      <section className="mx-auto grid max-w-7xl gap-14 px-5 py-16 sm:px-8 md:py-24 lg:grid-cols-[1fr_1.5fr]">
        <div className="lg:sticky lg:top-28 lg:self-start">
          {intro?.content ? (
            <>
              <div
                className="cms-contact-intro"
                dangerouslySetInnerHTML={{ __html: intro.content }}
              />
              {steps.length > 0 ? (
                <Reveal delay={200}>
                  <ol className="mt-7 space-y-3 border-t border-border pt-6 text-sm text-muted-foreground">
                    {steps.map((step, i) => (
                      <li key={step.id || `${step.text}-${i}`}>
                        <span className="mr-3 font-serif text-lg text-accent">{i + 1}</span>
                        {step.text}
                      </li>
                    ))}
                  </ol>
                </Reveal>
              ) : null}
            </>
          ) : (
            <>
              <Reveal as="p" className="eyebrow text-accent">
                Request an estimate
              </Reveal>
              <Lines
                as="h1"
                lines={["Tell us about", "your project."]}
                className="mt-5 text-5xl leading-[1.03] sm:text-6xl"
              />
              <Reveal delay={200} className="mt-7 space-y-4 text-muted-foreground">
                <p className="text-lg leading-relaxed">
                  Let's talk about the next step. Share a few details below — there's no obligation, and we'll follow
                  up using the contact method you prefer.
                </p>
                <ol className="space-y-3 border-t border-border pt-6 text-sm">
                  {steps.map((step, i) => (
                    <li key={step.id || `${step.text}-${i}`}>
                      <span className="mr-3 font-serif text-lg text-accent">{i + 1}</span>
                      {step.text}
                    </li>
                  ))}
                </ol>
              </Reveal>
            </>
          )}
        </div>
        <Reveal delay={150}>
          <EstimateForm />
        </Reveal>
      </section>
    </>
  );
}
