-- mono (bymono.hu) hírlevél-feliratkozás – az adatbázis oldala.
--
-- Ez a fájl a Supabase-projektben már lefuttatott két migráció (mono_signups,
-- mono_signups_resend_sync) egyesített, olvasható másolata: dokumentáció és
-- újraépítési alap. Titkot nem tartalmaz.
--
-- Az út: weboldal → mono_signups (csak beszúrás) → trigger → mono-resend-sync
-- edge function → Resend-névjegy a „mono – hírlevél” szegmensben.

-- 1. A tábla ---------------------------------------------------------------

create table public.mono_signups (
  id bigint generated always as identity primary key,
  email text not null,
  created_at timestamptz not null default now(),
  -- Mikor került át a cím a Resendbe (null = még vár).
  resend_synced_at timestamptz,
  -- Sikertelen átküldési próbák száma; 5 után a sor kézi ránézésre vár.
  resend_attempts smallint not null default 0,
  constraint mono_signups_email_format check (
    char_length(email) between 6 and 254
    and email ~ '^[^[:space:]@]+@[^[:space:]@]+\.[^[:space:]@]{2,}$'
  )
);

comment on table public.mono_signups is
  'mono (bymono.hu) teaser: e-mail addresses of people who subscribed to the mono newsletter (e-mail marketing consent). Data controller: Reverb Content Kft. Insert-only for anon; synced to Resend by the mono-resend-sync edge function. Not part of the portal.';

create index mono_signups_pending on public.mono_signups (id) where resend_synced_at is null;

alter table public.mono_signups enable row level security;

-- A névtelen látogató kizárólag az e-mail oszlopot szúrhatja be: olvasni,
-- módosítani, törölni és más oszlopot írni nem tud.
revoke all on table public.mono_signups from anon, authenticated;
grant insert (email) on table public.mono_signups to anon;

create policy "mono teaser: anyone may sign up"
  on public.mono_signups
  for insert
  to anon
  with check (email is not null and char_length(email) <= 254);

-- 2. Védőkorlát: a nyilvános végpont ne tudja teleírni az adatbázist ----------

create function public.mono_signups_guard()
  returns trigger
  language plpgsql
  security definer
  set search_path = ''
as $$
begin
  if (select count(*) from public.mono_signups) >= 50000 then
    raise exception 'mono_signups is full' using errcode = '53400';
  end if;
  return new;
end;
$$;

revoke all on function public.mono_signups_guard() from public, anon, authenticated;

create trigger mono_signups_guard
  before insert on public.mono_signups
  for each row execute function public.mono_signups_guard();

-- 3. Átküldés a Resendbe ------------------------------------------------------

-- Megszólítja az edge functiont, ha van még át nem küldött sor. A hívás nem
-- visz adatot; a function maga olvassa ki a várakozó sorokat.
create function public.mono_resend_sync_ping()
  returns void
  language plpgsql
  security definer
  set search_path = ''
as $$
begin
  if exists (
    select 1 from public.mono_signups
    where resend_synced_at is null and resend_attempts < 5
  ) then
    perform net.http_post(
      url := 'https://onyynfpowjwsoivkefcz.supabase.co/functions/v1/mono-resend-sync',
      body := '{}'::jsonb,
      headers := '{"Content-Type": "application/json"}'::jsonb,
      timeout_milliseconds := 30000
    );
  end if;
end;
$$;

revoke all on function public.mono_resend_sync_ping() from public, anon, authenticated;

-- Beszúrás után azonnal szól; a feliratkozás akkor sem bukhat el, ha ez nem sikerül.
create function public.mono_signups_after_insert()
  returns trigger
  language plpgsql
  security definer
  set search_path = ''
as $$
begin
  begin
    perform public.mono_resend_sync_ping();
  exception when others then
    null;
  end;
  return null;
end;
$$;

revoke all on function public.mono_signups_after_insert() from public, anon, authenticated;

create trigger mono_signups_resend_sync
  after insert on public.mono_signups
  for each statement execute function public.mono_signups_after_insert();

-- Félóránként újrapróbálja, ami elakadt (hálózati hiba, forgalmi korlát, hiányzó kulcs).
select cron.schedule('mono-resend-sync', '*/30 * * * *', $$select public.mono_resend_sync_ping()$$);
