"use client";

/**
 * A „hamarosan” oldal: az üveg az esti jelenetben, közelről, lassan forogva –
 * mellette egyetlen mondat és egy e-mail-mező. Egérrel a kamera finoman követi
 * a mutatót; feliratkozás után az üveg a címkéjével szembefordul.
 */
import { useEffect, useRef, useState } from "react";
import { Logo } from "@/components/site/Logo";
import type { Director } from "@/components/scene/SceneCanvas";
import { SceneStage } from "@/components/scene/SceneStage";
import type { StageLayout } from "@/components/scene/journey-director";
import { POINTS, SCENES } from "@/components/scene/scene-config";
import { teaser } from "@/data/teaser";
import { useReducedMotion } from "@/lib/use-reduced-motion";
import { SignupForm } from "./SignupForm";

const TAU = Math.PI * 2;
/** A címke szemből, egy hajszálnyit elfordítva – így áll a renderelt képen is. */
const FRONT = 0.12;
/** Egy teljes fordulat nagyjából másfél perc. */
const SPEED = 0.07;

export function Teaser() {
  const reducedMotion = useReducedMotion();
  const director = useRef<Director | null>(null);
  const layout = useRef<StageLayout>({ zoom: 5.15, ax: 0.64, ay: 0.66, portrait: false });
  const motion = useRef({ yaw: FRONT, x: 0, y: 0, done: false });
  const thanks = useRef<HTMLHeadingElement>(null);
  const [done, setDone] = useState(false);

  useEffect(() => {
    director.current = (_elapsed, delta, viewport) => {
      const m = motion.current;
      if (m.done) m.yaw = Math.round((m.yaw - FRONT) / TAU) * TAU + FRONT;
      else if (!reducedMotion) m.yaw += delta * SPEED;
      const still = reducedMotion || m.done;
      return {
        scene: "este",
        nextScene: "este",
        blend: 0,
        // A nagyítás itt a magassághoz mért (lásd .stage-teaser a globals.css-ben).
        zoom:
          ((layout.current.zoom * viewport.height) / Math.max(viewport.width, viewport.height)) *
          (m.done ? 0.9 : 1),
        focus: POINTS.center,
        anchor: [layout.current.ax, layout.current.ay],
        yaw: m.yaw,
        orbit: still ? [0, 0] : [m.x * 0.16, m.y * -0.05],
        label: 1,
        pair: 0,
      };
    };
  }, [reducedMotion]);

  useEffect(() => {
    const onMove = (event: PointerEvent) => {
      if (event.pointerType !== "mouse") return;
      motion.current.x = (event.clientX / window.innerWidth) * 2 - 1;
      motion.current.y = (event.clientY / window.innerHeight) * 2 - 1;
    };
    window.addEventListener("pointermove", onMove, { passive: true });
    return () => window.removeEventListener("pointermove", onMove);
  }, []);

  useEffect(() => {
    if (done) thanks.current?.focus();
  }, [done]);

  return (
    <div className="relative isolate flex min-h-svh flex-col justify-between overflow-hidden">
      <SceneStage
        director={director}
        layout={layout}
        scenes={["este"]}
        poster={SCENES.este.still}
        posterAlt={teaser.posterAlt}
        className="stage-teaser absolute inset-0 -z-10"
      >
        <div aria-hidden="true" data-done={done} className="teaser-scrim absolute inset-0" />
      </SceneStage>

      <header className="wrap flex h-20 items-center justify-between">
        <Logo className="text-[1.625rem]" />
        <p className="label text-[0.625rem]">{teaser.label}</p>
      </header>

      <main id="tartalom" className="wrap pb-8 pt-[38svh] md:pb-12 md:pt-24">
        <div className="max-w-[29rem]">
          {done ? (
            <div role="status" className="rise">
              <h1 ref={thanks} tabIndex={-1} className="statement-lg">
                {teaser.done.statement}
              </h1>
              <p className="lede mt-4 text-muted">{teaser.done.text}</p>
            </div>
          ) : (
            <>
              <h1 className="statement-lg rise">{teaser.statement}</h1>
              <p className="lede rise mt-4 text-balance text-muted" style={{ "--i": 1 } as React.CSSProperties}>
                {teaser.lede}
              </p>
              <div className="rise" style={{ "--i": 2 } as React.CSSProperties}>
                <SignupForm
                  onDone={() => {
                    motion.current.done = true;
                    setDone(true);
                  }}
                />
              </div>
            </>
          )}
        </div>
      </main>
    </div>
  );
}
