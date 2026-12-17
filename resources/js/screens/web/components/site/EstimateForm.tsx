import { router, usePage } from "@inertiajs/react";
import { useEffect, useState, type FormEvent } from "react";
import Swal from "sweetalert2";
import { z } from "zod";
import { serviceOptions } from "@/data/site";

export const estimateSchema = z.object({
  full_name: z.string().trim().min(1, "Please enter your name").max(120),
  email: z.string().trim().min(1, "Please enter your email").email("Please enter a valid email").max(255),
  phone: z.string().trim().max(40).optional(),
  service: z.string().trim().min(1, "Please choose a service").max(80),
  project_location: z.string().trim().max(200).optional(),
  preferred_contact: z.enum(["email", "phone", "either"]),
  description: z
    .string()
    .trim()
    .min(1, "Please tell us about the project")
    .min(10, "A sentence or two about the project helps us prepare")
    .max(4000),
});

const field =
  "mt-2 w-full border border-input bg-card px-4 py-3.5 text-base outline-hidden transition-colors focus:border-foreground aria-invalid:border-destructive";
const label = "eyebrow text-[0.65rem] text-muted-foreground";

type SharedProps = {
  errors?: Record<string, string>;
};

function digitsOnly(value: string): string {
  return value.replace(/\D/g, "").slice(0, 10);
}

/** Format 10 US digits as (555) 555-5555 */
function formatUsPhone(digits: string): string {
  const d = digitsOnly(digits);
  if (d.length === 0) return "";
  if (d.length < 4) return `(${d}`;
  if (d.length < 7) return `(${d.slice(0, 3)}) ${d.slice(3)}`;
  return `(${d.slice(0, 3)}) ${d.slice(3, 6)}-${d.slice(6)}`;
}

function toE164(digits: string): string | null {
  const d = digitsOnly(digits);
  if (d.length === 0) return null;
  return `+1${d}`;
}

function UsFlag() {
  return (
    <span className="inline-flex items-center gap-1.5 text-sm" aria-hidden="true">
      <svg width="20" height="14" viewBox="0 0 20 14" className="shrink-0 rounded-[1px] shadow-sm">
        <rect width="20" height="14" fill="#B22234" />
        <path
          d="M0 1.08h20M0 3.23h20M0 5.38h20M0 7.54h20M0 9.69h20M0 11.85h20"
          stroke="#fff"
          strokeWidth="1.08"
        />
        <rect width="8" height="7.54" fill="#3C3B6E" />
      </svg>
      <span className="font-medium text-foreground">+1</span>
    </span>
  );
}

export function EstimateForm() {
  const page = usePage().props as SharedProps;
  const [errors, setErrors] = useState<Record<string, string>>({});
  const [status, setStatus] = useState<"idle" | "sending" | "error">("idle");
  const [phoneDigits, setPhoneDigits] = useState("");
  const [preferredContact, setPreferredContact] = useState<"email" | "phone" | "either">("email");

  useEffect(() => {
    if (page.errors && Object.keys(page.errors).length) {
      setErrors(page.errors);
      setStatus("idle");
    }
  }, [page.errors]);

  function onSubmit(e: FormEvent<HTMLFormElement>) {
    e.preventDefault();
    const form = e.currentTarget;
    const fd = Object.fromEntries(new FormData(form));
    const phoneValue = toE164(phoneDigits);

    const raw = {
      full_name: String(fd.full_name ?? ""),
      email: String(fd.email ?? ""),
      phone: phoneValue ?? "",
      service: String(fd.service ?? ""),
      project_location: String(fd.project_location ?? ""),
      preferred_contact: String(fd.preferred_contact ?? preferredContact),
      description: String(fd.description ?? ""),
    };

    const forParse = {
      ...raw,
      phone: raw.phone === "" ? undefined : raw.phone,
      project_location: raw.project_location.trim() === "" ? undefined : raw.project_location,
    };

    const parsed = estimateSchema.safeParse(forParse);
    if (!parsed.success) {
      const errs: Record<string, string> = {};
      for (const iss of parsed.error.issues) {
        const k = String(iss.path[0]);
        errs[k] ??= iss.message;
      }
      setErrors(errs);
      const first = Object.keys(errs)[0];
      if (first) document.getElementById(`f-${first}`)?.focus();
      return;
    }

    if (phoneDigits.length > 0 && phoneDigits.length < 10) {
      setErrors({ phone: "Enter a valid 10-digit US phone number" });
      document.getElementById("f-phone")?.focus();
      return;
    }

    setErrors({});
    setStatus("sending");
    router.post(
      "/estimate-requests",
      {
        ...parsed.data,
        phone: parsed.data.phone ?? null,
        project_location: parsed.data.project_location ?? null,
      },
      {
        preserveScroll: true,
        onSuccess: () => {
          setStatus("idle");
          form.reset();
          setPhoneDigits("");
          setPreferredContact("email");
          setErrors({});
          void Swal.fire({
            icon: "success",
            title: "Thank you — your request is in.",
            text: "We've received your project details and will be in touch using your preferred contact method.",
            confirmButtonText: "OK",
          });
        },
        onError: (serverErrors) => {
          const mapped: Record<string, string> = {};
          for (const [k, v] of Object.entries(serverErrors)) {
            mapped[k] = Array.isArray(v) ? String(v[0]) : String(v);
          }
          setErrors(mapped);
          setStatus(Object.keys(mapped).length ? "idle" : "error");
        },
        onFinish: () => {
          setStatus((s) => (s === "sending" ? "idle" : s));
        },
      },
    );
  }

  const err = (k: string) =>
    errors[k] ? (
      <p id={`e-${k}`} className="mt-1.5 text-sm text-destructive">
        {errors[k]}
      </p>
    ) : null;

  const a = (k: string) => ({
    id: `f-${k}`,
    name: k,
    "aria-invalid": !!errors[k] || undefined,
    "aria-describedby": errors[k] ? `e-${k}` : undefined,
  });

  return (
    <form onSubmit={onSubmit} noValidate className="grid gap-6 sm:grid-cols-2">
      <div>
        <label htmlFor="f-full_name" className={label}>
          Full name *
        </label>
        <input {...a("full_name")} autoComplete="name" className={field} />
        {err("full_name")}
      </div>
      <div>
        <label htmlFor="f-email" className={label}>
          Email *
        </label>
        <input {...a("email")} type="email" autoComplete="email" className={field} />
        {err("email")}
      </div>
      <div>
        <label htmlFor="f-phone" className={label}>
          Phone
        </label>
        <div
          className={`mt-2 flex items-stretch overflow-hidden border bg-card transition-colors focus-within:border-foreground ${
            errors.phone ? "border-destructive" : "border-input"
          }`}
        >
          <div className="flex items-center gap-2 border-r border-input bg-muted/40 px-3">
            <UsFlag />
          </div>
          <input
            {...a("phone")}
            type="tel"
            inputMode="numeric"
            autoComplete="tel-national"
            placeholder="(555) 555-5555"
            value={formatUsPhone(phoneDigits)}
            onChange={(e) => {
              setPhoneDigits(digitsOnly(e.target.value));
              if (errors.phone) {
                setErrors((prev) => {
                  const next = { ...prev };
                  delete next.phone;
                  return next;
                });
              }
            }}
            className="w-full bg-transparent px-4 py-3.5 text-base outline-hidden"
          />
        </div>
        {err("phone")}
      </div>
      <div>
        <label htmlFor="f-service" className={label}>
          Service needed *
        </label>
        <select {...a("service")} defaultValue="" className={field}>
          <option value="" disabled>
            Choose a service
          </option>
          {serviceOptions.map((s) => (
            <option key={s}>{s}</option>
          ))}
        </select>
        {err("service")}
      </div>
      <div className="sm:col-span-2">
        <label htmlFor="f-project_location" className={label}>
          Property / project location
        </label>
        <input {...a("project_location")} placeholder="Town or street" className={field} />
        {err("project_location")}
      </div>
      <fieldset className="sm:col-span-2">
        <legend className={label}>Preferred contact method</legend>
        <div className="mt-3 flex flex-wrap gap-3">
          {(["email", "phone", "either"] as const).map((v) => (
            <label
              key={v}
              className="flex min-h-11 cursor-pointer items-center gap-2 border border-input bg-card px-4 has-checked:border-foreground has-checked:bg-muted"
            >
              <input
                type="radio"
                name="preferred_contact"
                value={v}
                checked={preferredContact === v}
                onChange={() => setPreferredContact(v)}
                className="accent-foreground"
              />
              <span className="text-sm capitalize">{v}</span>
            </label>
          ))}
        </div>
      </fieldset>
      <div className="sm:col-span-2">
        <label htmlFor="f-description" className={label}>
          Tell us about the project *
        </label>
        <textarea {...a("description")} rows={5} className={field} />
        {err("description")}
      </div>
      <div className="flex flex-col gap-4 sm:col-span-2 sm:flex-row sm:items-center sm:justify-between">
        <p className="text-xs text-muted-foreground">
          Have photos? Mention it here and we'll ask for them when we follow up.
        </p>
        <button
          type="submit"
          disabled={status === "sending"}
          className="bg-primary px-8 py-4 text-xs font-semibold uppercase tracking-[0.2em] text-primary-foreground transition-colors hover:bg-accent disabled:opacity-60"
        >
          {status === "sending" ? "Sending…" : "Send my request"}
        </button>
      </div>
      {status === "error" && (
        <p role="alert" className="text-sm text-destructive sm:col-span-2">
          Something went wrong sending your request. Please try again in a moment.
        </p>
      )}
    </form>
  );
}
