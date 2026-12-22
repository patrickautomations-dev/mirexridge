@extends('layouts.admin', ['title' => $isGeneral ? 'Send General Email' : 'Send Email to '.$recipient->name])

@section('content')
@php
    $currentUser = auth()->user();
    $defaultSignatureName = old('signature_name', $currentUser->name ?: $currentUser->username);
    $defaultSignatureTitle = old('signature_title', 'MirexBroker Admin');
    $defaultSignatureEmail = old('signature_email', $currentUser->email);
    $formAction = $isGeneral ? route('admin.emails.send-all') : route('admin.users.email.send', $recipient);
    $previewGreeting = $isGeneral ? 'Hello MirexBroker community,' : 'Hello '.($recipient->name ?: $recipient->username).',';
@endphp

<header class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Email Manager</p>
        <h1 class="mt-1 text-lg font-bold text-[#121416]">{{ $isGeneral ? 'Send a general email' : 'Send email to '.$recipient->name }}</h1>
    </div>
    <a href="{{ $isGeneral ? route('admin.dashboard') : route('admin.users.show', $recipient) }}" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 transition hover:border-[#F57C3C] hover:text-[#F57C3C]">Back</a>
</header>

@if($errors->any())
    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        <ul class="list-inside list-disc space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<div class="grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_360px]">
    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="rounded-lg border border-[#F57C3C]/20 bg-[#F57C3C]/5 px-4 py-3 text-xs text-slate-600">
            @if($isGeneral)
                This announcement will be sent to <strong class="text-[#121416]">{{ $usersCount }} users</strong>.
            @else
                This message will be sent only to <strong class="text-[#121416]">{{ $recipient->name }}</strong> at {{ $recipient->email }}.
            @endif
        </div>

        <form method="POST" action="{{ $formAction }}" class="mt-5 space-y-5">
            @csrf
            <div>
                <label for="subject" class="mb-1.5 block text-xs font-bold text-slate-700">Subject</label>
                <input id="subject" name="subject" type="text" maxlength="150" required value="{{ old('subject') }}" placeholder="Enter a clear subject line" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-[#d1111c] focus:ring-2 focus:ring-[#d1111c]/10">
            </div>
            <div>
                <label for="body" class="mb-1.5 block text-xs font-bold text-slate-700">Message</label>
                <textarea id="body" name="body" rows="10" maxlength="10000" required placeholder="Write your message here..." class="w-full resize-y rounded-lg border border-slate-200 px-3 py-2.5 text-sm leading-6 outline-none transition focus:border-[#d1111c] focus:ring-2 focus:ring-[#d1111c]/10">{{ old('body') }}</textarea>
                <p class="mt-1 text-[11px] text-slate-400">Line breaks are preserved in the email.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="action_url" class="mb-1.5 block text-xs font-bold text-slate-700">Button URL <span class="font-normal text-slate-400">(optional)</span></label>
                    <input id="action_url" name="action_url" type="url" maxlength="255" value="{{ old('action_url') }}" placeholder="https://..." class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-[#d1111c] focus:ring-2 focus:ring-[#d1111c]/10">
                </div>
                <div>
                    <label for="action_text" class="mb-1.5 block text-xs font-bold text-slate-700">Button text <span class="font-normal text-slate-400">(optional)</span></label>
                    <input id="action_text" name="action_text" type="text" maxlength="80" value="{{ old('action_text') }}" placeholder="Open your account" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-[#d1111c] focus:ring-2 focus:ring-[#d1111c]/10">
                </div>
            </div>

            <div class="border-t border-slate-100 pt-5">
                <p class="mb-3 text-xs font-bold uppercase tracking-[0.12em] text-slate-500">Email signature</p>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="signature_name" class="mb-1.5 block text-xs font-bold text-slate-700">Full name</label>
                        <input id="signature_name" name="signature_name" type="text" maxlength="100" required value="{{ $defaultSignatureName }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-[#d1111c] focus:ring-2 focus:ring-[#d1111c]/10">
                    </div>
                    <div>
                        <label for="signature_title" class="mb-1.5 block text-xs font-bold text-slate-700">Title</label>
                        <input id="signature_title" name="signature_title" type="text" maxlength="100" value="{{ $defaultSignatureTitle }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-[#d1111c] focus:ring-2 focus:ring-[#d1111c]/10">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="signature_email" class="mb-1.5 block text-xs font-bold text-slate-700">Reply-to email</label>
                        <input id="signature_email" name="signature_email" type="email" maxlength="150" value="{{ $defaultSignatureEmail }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-[#d1111c] focus:ring-2 focus:ring-[#d1111c]/10">
                        <p class="mt-1 text-[11px] text-slate-400">Replies will go to this address and it will appear in the signature.</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ $isGeneral ? route('admin.dashboard') : route('admin.users.show', $recipient) }}" class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-600">Cancel</a>
                <button type="submit" class="rounded-lg bg-[#d1111c] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#b50e18]">
                    {{ $isGeneral ? 'Send to all users' : 'Send email' }}
                </button>
            </div>
        </form>
    </section>

    <aside class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:sticky lg:top-4">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-bold text-[#121416]">Live preview</h2>
            <span class="rounded-full bg-[#F57C3C]/10 px-2.5 py-1 text-[10px] font-bold uppercase text-[#F57C3C]">{{ $isGeneral ? 'Announcement' : 'Personal message' }}</span>
        </div>
        <div class="mt-4 overflow-hidden rounded-lg border border-slate-200">
            <div class="flex items-center gap-2 border-b-2 border-[#d1111c] px-4 py-3">
                <img src="{{ asset('images/logo.svg') }}" alt="" class="h-7 w-7">
                <span class="text-sm font-bold text-[#121416]">MirexBroker</span>
            </div>
            <div class="p-4">
                <h3 id="preview-subject" class="text-base font-bold text-[#121416]">{{ old('subject', $isGeneral ? 'Your subject line' : 'A message for you') }}</h3>
                <p id="preview-greeting" class="mt-3 text-xs text-slate-600">{{ $previewGreeting }}</p>
                <p id="preview-body" class="mt-2 whitespace-pre-line text-xs leading-5 text-slate-500">{{ old('body', 'Your message will appear here.') }}</p>
                <div class="mt-4 border-l-2 border-[#d1111c] pl-3">
                    <p id="preview-signature-name" class="text-xs font-bold text-[#121416]">{{ $defaultSignatureName }}</p>
                    <p id="preview-signature-title" class="text-[11px] text-slate-500">{{ $defaultSignatureTitle }}</p>
                    <p id="preview-signature-email" class="text-[11px] text-[#d1111c]">{{ $defaultSignatureEmail }}</p>
                    <p class="mt-1 text-[11px] text-slate-400">MirexBroker</p>
                </div>
            </div>
        </div>
        <p class="mt-4 text-[11px] leading-5 text-slate-400">The final email uses a responsive layout with your signature, support link, and optional action button.</p>
    </aside>
</div>

<script>
    const previewFields = [
        ['subject', 'preview-subject'],
        ['body', 'preview-body'],
        ['signature_name', 'preview-signature-name'],
        ['signature_title', 'preview-signature-title'],
        ['signature_email', 'preview-signature-email'],
    ];

    previewFields.forEach(([inputId, previewId]) => {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);

        if (!input || !preview) {
            return;
        }

        input.addEventListener('input', () => {
            preview.textContent = input.value || preview.dataset.placeholder || '';
        });
    });
</script>
@endsection
