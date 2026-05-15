<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-[95%] space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-800">{{ __('Assurés') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Recherche rapide dans les assurés et lien direct avec les polices') }}</p>
                </div>

                @if(auth()->user()->hasPermission('can_create_client'))
                    <a href="{{ route('clients.create') }}" class="inline-flex items-center rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-700">
                        {{ __('Nouvel assuré') }}
                    </a>
                @endif
            </div>

            @if(session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Total des assurés') }}</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($totalClients ?? $clients->total()) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Résultats de la page') }}</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($clients->count()) }}</div>
                </div>
            </section>

            <form method="GET" action="{{ route('clients.index') }}" class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex flex-col gap-3 md:flex-row">
                    <div class="flex-1">
                        <label for="search" class="block text-sm font-semibold text-slate-700">{{ __('Recherche') }}</label>
                        <input
                            id="search"
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="{{ __('Nom, téléphone ou CIN...') }}"
                            class="mt-1 block w-full rounded-lg border-slate-300"
                        >
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="inline-flex items-center rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">
                            {{ __('Recherche') }}
                        </button>
                        <a href="{{ route('clients.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            {{ __('Réinitialiser') }}
                        </a>
                    </div>
                </div>
            </form>

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Nom complet') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Téléphone') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Téléphone 2') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('CIN') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Polices') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($clients as $client)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ $client->full_name }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $client->phone }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-600">{{ $client->phone2 ?: '-' }}</td>
                                    <td class="px-4 py-3 text-sm font-mono text-slate-700">{{ $client->id_card_number ?: '-' }}</td>
                                    <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ number_format((int) ($client->policies_count ?? 0)) }}</td>
                                    <td class="px-4 py-3 text-center text-sm">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('clients.show', $client) }}" class="rounded-md border border-slate-300 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                {{ __('Afficher') }}
                                            </a>
                                            @if(auth()->user()->hasPermission('can_edit_client'))
                                                <a href="{{ route('clients.edit', $client) }}" class="rounded-md border border-sky-200 bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-100">
                                                    {{ __('Modifier') }}
                                                </a>
                                            @endif
                                            @if(auth()->user()->hasPermission('can_delete_client'))
                                                <form action="{{ route('clients.destroy', $client) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Confirmer la suppression ?') }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-md border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                                        {{ __('Supprimer') }}
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-10 text-center text-sm text-slate-500">
                                        {{ __('Aucun assuré') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 px-4 py-3">
                    {{ $clients->links() }}
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
