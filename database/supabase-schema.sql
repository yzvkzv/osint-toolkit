-- YUSUP INDUSTRIES / OSINT Toolkit
-- Initial private search-history table. Run in Supabase SQL Editor.
-- RLS is enabled and no public policies are created: access is denied by default.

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

-- Policies intentionally omitted until Supabase Auth is configured.
-- Never add anon/public read or write policies for private search history.
