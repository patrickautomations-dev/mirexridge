@extends('layouts.admin', ['title' => 'All Users'])

@section('content')
@php
    $allEmails = $users->getCollection()->pluck('email')->filter()->implode(',');
    $filterUrl = function (string $filter) use ($q): string {
        return route('admin.users.index', array_filter([
            'q' => $q !== '' ? $q : null,
            'status' => $filter !== 'all' ? $filter : null,
        ]));
    };
    $filters = [
        ['key' => 'all', 'label' => 'All users'],
        ['key' => 'active', 'label' => 'Active'],
        ['key' => 'suspended', 'label' => 'Deactivated'],
    ];
@endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold tracking-tight text-[#121416]">All Users</h1>
    <a href="{{ $allEmails !== '' ? 'mailto:'.$allEmails : '#' }}" class="rounded-md bg-[#F57C3C] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#e46d2f]">Send Email TO All Users</a>
</div>

<section class="mt-5 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex w-full max-w-sm items-center gap-2">
            @if($status !== 'all')<input type="hidden" name="status" value="{{ $status }}">@endif
            <input type="search" name="q" value="{{ $q }}" placeholder="Search emails username" class="w-full rounded-md border border-slate-200 px-3 py-2 text-xs focus:border-[#F57C3C] focus:outline-none">
            <button type="submit" class="rounded-md bg-[#F57C3C] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#e46d2f]">Search</button>
        </form>
        <div class="flex flex-wrap gap-2">
            @foreach($filters as $filter)
                @php $active = $status === $filter['key']; @endphp
                <a href="{{ $filterUrl($filter['key']) }}" class="rounded-md px-3 py-1.5 text-xs font-bold transition {{ $active ? 'bg-[#101924] text-white' : 'border border-slate-200 text-slate-600 hover:border-[#F57C3C] hover:text-[#F57C3C]' }}">{{ $filter['label'] }}</a>
            @endforeach
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[960px] text-left text-xs">
            <thead class="bg-[#EDF0FD] text-[11px] font-semibold uppercase tracking-wide text-[#121416]">
                <tr>
                    <th class="px-5 py-3">Username</th>
                    <th class="px-5 py-3">Full Name</th>
                    <th class="px-5 py-3">Phone</th>
                    <th class="px-5 py-3">Email</th>
                    <th class="px-5 py-3">Country</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $u)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-[#121416]">
                            {{ '@'.($u->username ?? 'user') }}
                            @if($u->is_admin)<span class="ml-1 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold text-slate-700">Admin</span>@endif
                        </td>
                        <td class="px-5 py-3 text-slate-700">{{ $u->name }}</td>
                        <td class="px-5 py-3 text-slate-600">&mdash;</td>
                        <td class="px-5 py-3 text-slate-600">{{ $u->email }}</td>
                    <td class="px-5 py-3 text-slate-600">@if($u->country){{ $u->country }}@else&mdash;@endif</td>
                    <td class="px-5 py-3">
                        @if($u->is_active)
                            <span class="rounded-full bg-[#47C363]/15 px-2.5 py-1 text-[11px] font-bold text-[#2E8B45]">Active</span>
                        @else
                            <span class="rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-bold text-red-700">Deactivated</span>
                        @endif
                    </td>
                        <td class="px-5 py-3">
                            <a href="{{ route('admin.users.show', $u) }}" class="inline-flex items-center gap-1.5 rounded-md border border-[#F57C3C] px-3 py-1.5 text-[11px] font-bold text-[#F57C3C] transition hover:bg-[#F57C3C]/10">
                                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"></path><path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"></path></svg>
                                Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-slate-500">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())<div class="border-t border-slate-200 px-5 py-4">{{ $users->links() }}</div>@endif
</section>
@endsection
