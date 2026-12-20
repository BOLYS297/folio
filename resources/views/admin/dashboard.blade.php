@extends('admin.layout')

@section('content')
<div class="mx-auto max-w-5xl space-y-8">
    <div>
        <span class="font-mono text-xs text-emerald-600 dark:text-emerald-400">OVERVIEW</span>
        <h1 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white">Dashboard Full-Stack</h1>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
        <div class="bento-card rounded-2xl p-5">
            <div class="font-mono text-xs text-zinc-500">PROJETS</div>
            <div class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white">{{ $stats['projects'] }}</div>
            <div class="text-xs text-emerald-600 dark:text-emerald-400">{{ $stats['published_projects'] }} publiés</div>
        </div>
        <div class="bento-card rounded-2xl p-5">
            <div class="font-mono text-xs text-zinc-500">ARTICLES</div>
            <div class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white">{{ $stats['articles'] }}</div>
        </div>
        <div class="bento-card rounded-2xl p-5">
            <div class="font-mono text-xs text-zinc-500">COMPÉTENCES</div>
            <div class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white">{{ $stats['skills'] }}</div>
        </div>
        <div class="bento-card rounded-2xl p-5">
            <div class="font-mono text-xs text-zinc-500">MESSAGES NON LUS</div>
            <div class="mt-1 text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $stats['unread_messages'] }}</div>
            <div class="text-xs text-zinc-500">sur {{ $stats['total_messages'] }}</div>
        </div>
    </div>

    <!-- Settings Form -->
    <div class="bento-card rounded-3xl p-6 sm:p-8">
        <h2 class="mb-5 text-lg font-bold text-zinc-900 dark:text-white">Identité & Paramètres du Portfolio</h2>
        <form enctype="multipart/form-data" method="POST" action="{{ route('admin.settings.update') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @csrf

            <label class="block text-sm">Portrait · .jpg,.jpeg,.png,.webp · 2 Mo
                <input class="mt-2 block w-full text-xs file:rounded-lg file:bg-orange-100 file:p-2 file:text-black" type="file" name="portrait" accept=".jpg,.jpeg,.png,.webp">
                @if(!empty($settings['portrait']))
                    <a class="underline" href="{{ $settings['portrait'] }}" target="_blank">Voir le fichier actuel</a>
                @endif
            </label>

            <label class="block text-sm">CV · .pdf · 2 Mo
                <input class="mt-2 block w-full text-xs file:rounded-lg file:bg-orange-100 file:p-2 file:text-black" type="file" name="cv" accept=".pdf">
                @if(!empty($settings['cv']))
                    <a class="underline" href="{{ $settings['cv'] }}" target="_blank">Voir le fichier actuel</a>
                @endif
            </label>

            <label class="sm:col-span-2">Parcours (français)
                <textarea name="story" rows="6" class="mt-2 w-full rounded-xl border p-3 text-sm">{{ old('story', $settings['story'] ?? __('portfolio.story', [], 'fr')) }}</textarea>
            </label>

            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Nom / Pseudo</label>
                <input type="text" name="developer_name" value="{{ old('developer_name', $settings['developer_name'] ?? 'Bolys') }}" required class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>
            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Titre / Rôle</label>
                <input type="text" name="role_title" value="{{ old('role_title', $settings['role_title'] ?? '') }}" required class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>
            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Badge Disponibilité</label>
                <input type="text" name="availability" value="{{ old('availability', $settings['availability'] ?? '') }}" required class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>
            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Localisation</label>
                <input type="text" name="location" value="{{ old('location', $settings['location'] ?? '') }}" class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>
            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Email Contact</label>
                <input type="email" name="email_contact" value="{{ old('email_contact', $settings['email_contact'] ?? '') }}" required class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>
            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Années d'expérience</label>
                <input type="text" name="years_exp" value="{{ old('years_exp', $settings['years_exp'] ?? '') }}" class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>
            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">GitHub URL</label>
                <input type="url" name="github_url" value="{{ old('github_url', $settings['github_url'] ?? '') }}" class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>
            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">LinkedIn URL</label>
                <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $settings['linkedin_url'] ?? '') }}" class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Bio courte</label>
                <textarea name="bio_short" rows="3" required class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">{{ old('bio_short', $settings['bio_short'] ?? '') }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="rounded-xl bg-emerald-500 px-5 py-2 text-xs font-semibold text-zinc-950 hover:bg-emerald-400">
                    Enregistrer les paramètres
                </button>
            </div>
        </form>
    </div>

    <!-- Recent Messages -->
    <div class="bento-card rounded-3xl p-6">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Derniers messages</h2>
            <a href="{{ route('admin.messages.index') }}" class="font-mono text-xs text-emerald-600 dark:text-emerald-400 hover:underline">Tout voir →</a>
        </div>
        <div class="divide-y divide-zinc-200 dark:divide-white/[0.06]">
            @forelse($recentMessages as $msg)
                <div class="flex items-center justify-between py-3 text-sm">
                    <div>
                        <span class="font-medium text-zinc-900 dark:text-white">{{ $msg->name }}</span>
                        <span class="mx-2 text-zinc-400 dark:text-zinc-600">•</span>
                        <span class="text-zinc-600 dark:text-zinc-400">{{ $msg->subject }}</span>
                    </div>
                    <span class="rounded-md px-2 py-0.5 font-mono text-[10px] uppercase {{ $msg->status === 'unread' ? 'bg-amber-500/15 text-amber-700 dark:text-amber-300' : 'bg-zinc-200 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400' }}">
                        {{ $msg->status }}
                    </span>
                </div>
            @empty
                <p class="py-4 text-xs text-zinc-500">Aucun message reçu.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
