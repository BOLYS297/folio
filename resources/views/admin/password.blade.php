@extends('admin.layout')

@section('content')
<div class="mx-auto max-w-xl space-y-6">
    <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Changer mon mot de passe</h1>
    <form action="{{ route('admin.password.update') }}" method="POST" class="bento-card space-y-5 rounded-3xl p-6 sm:p-8">
        @csrf
        @method('PUT')
        @foreach(['current_password' => 'Mot de passe actuel', 'password' => 'Nouveau mot de passe', 'password_confirmation' => 'Confirmer le nouveau mot de passe'] as $field => $label)
            <label class="block text-sm font-medium text-zinc-800 dark:text-zinc-100">
                {{ $label }}
                <input type="password" required name="{{ $field }}"
                    autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}"
                    @if($field !== 'current_password') minlength="12" @endif
                    class="mt-2 block w-full rounded-xl border border-zinc-300 bg-white px-4 py-3 focus:outline-emerald-600 dark:border-white/10 dark:bg-zinc-950">
                @if($field === 'password')
                    <span class="mt-2 block text-xs text-zinc-600 dark:text-zinc-400">Au moins 12 caractères, différents du mot de passe actuel.</span>
                @endif
            </label>
        @endforeach
        <button type="submit" class="cursor-pointer rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800">Enregistrer le nouveau mot de passe</button>
    </form>
</div>
@endsection
