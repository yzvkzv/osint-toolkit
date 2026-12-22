-- YUSUP INDUSTRIES / OSINT Toolkit
-- Private search history: each authenticated user can access only their own rows.

create table if not exists public.osint_search_history (
    id bigint generated always as identity primary key,
    user_id uuid not null references auth.users(id) on delete cascade,
    tool_name text not null check (char_length(tool_name) between 1 and 80),
    query_label text not null check (char_length(query_label) between 1 and 500),
    result_summary text,
    created_at timestamptz not null default now()
);

create index if not exists osint_search_history_user_created_idx
    on public.osint_search_history (user_id, created_at desc);

alter table public.osint_search_history enable row level security;

-- Idempotent policies: users can only select/insert/delete their own history.
drop policy if exists "Users read own OSINT history" on public.osint_search_history;
create policy "Users read own OSINT history"
    on public.osint_search_history for select to authenticated
    using (auth.uid() = user_id);

drop policy if exists "Users insert own OSINT history" on public.osint_search_history;
create policy "Users insert own OSINT history"
    on public.osint_search_history for insert to authenticated
    with check (auth.uid() = user_id);

drop policy if exists "Users delete own OSINT history" on public.osint_search_history;
create policy "Users delete own OSINT history"
    on public.osint_search_history for delete to authenticated
    using (auth.uid() = user_id);

grant select, insert, delete on public.osint_search_history to authenticated;
grant usage, select on sequence public.osint_search_history_id_seq to authenticated;
