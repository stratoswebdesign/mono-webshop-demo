"use client";

import { useId, useRef, useState } from "react";
import Link from "next/link";
import { teaser } from "@/data/teaser";
import { isEmail, submitSignup } from "@/lib/signup";

/** Egyetlen mező: e-mail-cím. Siker után a szülő váltja át a képernyőt. */
export function SignupForm({ onDone }: { onDone: () => void }) {
  const id = useId();
  const input = useRef<HTMLInputElement>(null);
  const [email, setEmail] = useState("");
  const [sending, setSending] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const fail = (message: string) => {
    setError(message);
    input.current?.focus();
  };

  return (
    <form
      noValidate
      className="mt-7"
      onSubmit={async (event) => {
        event.preventDefault();
        if (sending) return;
        if (!email.trim()) return fail(teaser.errors.empty);
        if (!isEmail(email)) return fail(teaser.errors.invalid);
        setError(null);
        setSending(true);
        const result = await submitSignup(email);
        setSending(false);
        if (result === "ok") onDone();
        else fail(result === "unavailable" ? teaser.errors.unavailable : teaser.errors.failed);
      }}
    >
      <div className="flex flex-col gap-4 sm:flex-row sm:items-end sm:gap-6">
        <div className="min-w-0 flex-1">
          <label htmlFor={`${id}-email`} className="label block text-[0.625rem] text-muted">
            {teaser.emailLabel}
          </label>
          <input
            ref={input}
            id={`${id}-email`}
            name="email"
            type="email"
            autoComplete="email"
            inputMode="email"
            autoCapitalize="none"
            spellCheck={false}
            required
            value={email}
            onChange={(event) => {
              setEmail(event.target.value);
              if (error) setError(null);
            }}
            aria-invalid={error ? true : undefined}
            aria-describedby={error ? `${id}-hiba` : `${id}-hozzajarulas`}
            className="field-input field-on-scene"
          />
        </div>
        <button type="submit" className="btn btn-primary shrink-0" aria-busy={sending || undefined}>
          {sending ? teaser.sending : teaser.submit}
        </button>
      </div>
      <p id={`${id}-hiba`} role="alert" className="field-error mt-2 min-h-5 text-sm">
        {error}
      </p>
      <p id={`${id}-hozzajarulas`} className="mt-2 max-w-sm text-[0.6875rem] leading-relaxed text-muted">
        {teaser.consent.before}
        <Link href="/adatkezeles" className="link-line text-fg">
          {teaser.consent.link}
        </Link>
        {teaser.consent.after}
      </p>
    </form>
  );
}
