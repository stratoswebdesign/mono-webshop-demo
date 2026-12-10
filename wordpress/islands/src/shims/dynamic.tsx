import { lazy, Suspense, type ComponentType } from "react";

/** next/dynamic helyett React.lazy – a 3D kód külön csomagban, igény szerint töltődik. */
export default function dynamic<P extends object>(
  loader: () => Promise<{ default: ComponentType<P> }>,
  _options?: { ssr?: boolean },
) {
  const Lazy = lazy(loader);
  return function Dynamic(props: P) {
    return (
      <Suspense fallback={null}>
        <Lazy {...props} />
      </Suspense>
    );
  };
}
