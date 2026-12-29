@extends('layouts.admin')

@section('title', 'Email Inbox - Admin')
@section('header', 'Order Email Inbox (Temp / Local Mail Viewer)')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-sm text-slate-600">
            Every order notification sent to <strong class="text-slate-900">{{ config('mail.admin_email') }}</strong> is captured here for instant viewing.
        </p>
        <p class="text-xs text-slate-400 mt-0.5">
            Active Mailer: <code class="bg-slate-200 px-1.5 py-0.5 rounded text-slate-700">{{ config('mail.default') }}</code>
        </p>
    </div>

    @if(!empty($emails))
        <form action="{{ route('admin.emails.clear') }}" method="POST" onsubmit="return confirm('Clear all saved emails?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 text-sm font-semibold transition">
                Clear Inbox
            </button>
        </form>
    @endif
</div>

@if(empty($emails))
    <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
        <p class="text-lg font-bold text-slate-700">No order emails yet</p>
        <p class="text-sm text-slate-500 mt-1">When a user buys a product, the admin notification email will appear here immediately.</p>
    </div>
@else
    <div class="space-y-6">
        @foreach($emails as $mail)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3 text-sm">
                    <div class="space-y-0.5">
                        <p class="font-bold text-slate-900">{{ $mail['subject'] ?? 'New Order' }}</p>
                        <p class="text-xs text-slate-500">
                            To: <span class="font-semibold text-slate-700">{{ implode(', ', $mail['to'] ?? []) }}</span>
                            &bull; From: <span class="text-slate-600">{{ $mail['from'] ?? config('mail.from.address') }}</span>
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase {{ ($mail['status'] ?? '') === 'sent' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ $mail['status'] ?? 'logged' }}
                        </span>
                        <span class="text-xs text-slate-500">{{ $mail['sent_at'] ?? '' }}</span>
                    </div>
                </div>

                @if(!empty($mail['error']))
                    <div class="px-6 py-2 bg-red-50 text-xs text-red-700 border-b border-red-100">
                        SMTP Error: {{ $mail['error'] }}
                    </div>
                @endif

                <div class="p-4 bg-slate-100">
                    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                        {!! $mail['html'] ?? '' !!}
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
