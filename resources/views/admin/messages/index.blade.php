@extends('admin.layout')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <div>
        <span class="font-mono text-xs text-emerald-600 dark:text-emerald-400">INBOX // CONTACT</span>
        <h1 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white">Messages Reçus</h1>
    </div>

    <div class="space-y-4">
        @forelse($messages as $msg)
            <div class="bento-card rounded-3xl p-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-zinc-900 dark:text-white">{{ $msg->name }}</span>
                            <span class="font-mono text-xs text-zinc-500 dark:text-zinc-400">&lt;{{ $msg->email }}&gt;</span>
                            @if($msg->budget)
                                <span class="rounded-md bg-emerald-500/15 px-2 py-0.5 font-mono text-[10px] text-emerald-700 dark:text-emerald-300">{{ $msg->budget }}</span>
                            @endif
                        </div>
                        <div class="mt-1 text-sm font-medium text-zinc-800 dark:text-zinc-200">{{ $msg->subject }}</div>
                    </div>

                    <div class="flex items-center gap-2">
                        <form method="POST" action="{{ route('admin.messages.status', $msg) }}">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="rounded-lg border border-zinc-300 bg-white px-2.5 py-1 font-mono text-xs text-zinc-700 dark:border-white/10 dark:bg-zinc-950 dark:text-zinc-300">
                                @foreach(['unread' => 'Non lu', 'read' => 'Lu', 'replied' => 'Répondu', 'archived' => 'Archivé'] as $val => $label)
                                    <option value="{{ $val }}" @selected($msg->status === $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </form>
                        <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" onsubmit="return confirm('Supprimer ce message ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-lg border border-rose-500/30 px-2.5 py-1 text-xs text-rose-600 hover:bg-rose-500/10 dark:text-rose-300">Supprimer</button>
                        </form>
                    </div>
                </div>

                <p class="mt-4 whitespace-pre-line rounded-2xl border border-zinc-200 bg-white/70 p-4 text-sm text-zinc-700 dark:border-white/[0.06] dark:bg-zinc-950/60 dark:text-zinc-300">{{ $msg->message }}</p>
                <div class="mt-2 font-mono text-[10px] text-zinc-500">Reçu le {{ $msg->created_at->format('d/m/Y à H:i') }}</div>
            </div>
        @empty
            <div class="bento-card rounded-3xl p-10 text-center text-xs text-zinc-500">Boîte de réception vide.</div>
        @endforelse
    </div>
</div>
@endsection
