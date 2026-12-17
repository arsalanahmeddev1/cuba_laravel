import type { PageProps as InertiaPageProps } from "@inertiajs/core";

export interface SharedProps {
  auth?: {
    user: unknown;
  };
  appName?: string;
  [key: string]: unknown;
}

export type PageProps<T extends Record<string, unknown> = Record<string, unknown>> = InertiaPageProps &
  SharedProps &
  T;