import "../../../css/app.css";
import { createInertiaApp } from "@inertiajs/react";
import { createRoot } from "react-dom/client";
import type { ReactNode } from "react";
import { resolvePageComponent } from "laravel-vite-plugin/inertia-helpers";
import SiteLayout from "./Layouts/SiteLayout";

const appName = import.meta.env.VITE_APP_NAME ?? "San Souci Roofing & General Contracting";

createInertiaApp({
  title: (title) => (title ? title : appName),
  resolve: async (name) => {
    const page = (await resolvePageComponent(
      `./Pages/${name}.tsx`,
      import.meta.glob("./Pages/**/*.tsx"),
    )) as { default: { layout?: (page: ReactNode) => ReactNode } & (() => ReactNode) };
    page.default.layout =
      page.default.layout ??
      ((pageContent: ReactNode) => <SiteLayout>{pageContent}</SiteLayout>);
    return page;
  },
  setup({ el, App, props }) {
    createRoot(el).render(<App {...props} />);
  },
  progress: {
    color: "#3d4f5f",
  },
});