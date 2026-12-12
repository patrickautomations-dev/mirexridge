@extends('layouts.admin', ['title' => 'Profile'])

@section('content')
@php $user = auth()->user(); @endphp
<div class="mx-auto max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <h2 class="text-base font-bold text-slate-900">Admin profile</h2>
    <p class="mt-1 text-xs text-slate-500">Signed-in administrator account.</p>
    <div class="mt-6 grid gap-4 sm:grid-cols-2 text-sm">
        <div><p class="text-slate-500">Name</p><p class="mt-1 font-semibold text-slate-900">{{ $user->name }}</p></div>
        <div><p class="text-slate-500">Email</p><p class="mt-1 font-semibold text-slate-900">{{ $user->email }}</p></div>
        <div><p class="text-slate-500">Username</p><p class="mt-1 font-semibold text-slate-900">{{ $user->username ?? '—' }}</p></div>
        <div><p class="text-slate-500">Role</p><p class="mt-1 font-semibold text-emerald-700">Administrator</p></div>
    </div>
</div>
@endsection
