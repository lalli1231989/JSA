<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-[95%] space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-800">{{ __('Sinistres') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Suivi des déclarations de sinistres et état de traitement') }}</p>
                </div>

                <a href="{{ route('claims.create') }}" class="inline-flex items-center rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-700">
                    {{ __('Nouveau sinistre') }}
                </a>
            </div>

            @if(session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-800">
                    {{ session('error') }}
                </div>
            @endif

            <section class="grid grid-cols-2 gap-3 lg:grid-cols-5">
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Total des sinistres') }}</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($stats['total'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Déclaré') }}</div>
                    <div class="mt-2 text-2xl font-bold text-sky-700">{{ number_format($stats['reported'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('En révision') }}</div>
                    <div class="mt-2 text-2xl font-bold text-amber-700">{{ number_format($stats['under_review'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Approuvé') }}</div>
                    <div class="mt-2 text-2xl font-bold text-emerald-700">{{ number_format($stats['approved'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Réglé') }}</div>
                    <div class="mt-2 text-2xl font-bold text-violet-700">{{ number_format($stats['settled'] ?? 0) }}</div>
                </div>
            </section>

            <form method="GET" action="{{ route('claims.index') }}" class="grid grid-cols-1 gap-4 rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-3">
                <div>
                    <label for="search" class="block text-sm font-semibold text-slate-700">{{ __('Recherche') }}</label>
                    <input
                        id="search"
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="{{ __('N° Police, N° déclaration ou véhicule...') }}"
                        class="mt-1 block w-full rounded-lg border-slate-300"
                    >
                </div>
                <div>
                    <label for="status" class="block text-sm font-semibold text-slate-700">{{ __('Statut') }}</label>
                    <select id="status" name="status" class="mt-1 block w-full rounded-lg border-slate-300">
                        <option value="">{{ __('Tous') }}</option>
                        <option value="reported" @selected(request('status') === 'reported')>{{ __('Déclaré') }}</option>
                        <option value="under_review" @selected(request('status') === 'under_review')>{{ __('En révision') }}</option>
                        <option value="approved" @selected(request('status') === 'approved')>{{ __('Approuvé') }}</option>
                        <option value="rejected" @selected(request('status') === 'rejected')>{{ __('Rejeté') }}</option>
                        <option value="settled" @selected(request('status') === 'settled')>{{ __('Réglé') }}</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="inline-flex items-center rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">
                        {{ __('Recherche') }}
                    </button>
                    <a href="{{ route('claims.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        {{ __('Réinitialiser') }}
                    </a>
                </div>
            </form>

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('N° Déclaration') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Police / Assuré') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Type de sinistre') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Véhicule') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Date du sinistre') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Montant réclamé') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Indemnisation') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Statut') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($claims as $claim)
                                @php
                                    $statusColor = match($claim->status) {
                                        'reported' => 'bg-sky-100 text-sky-800',
                                        'under_review' => 'bg-amber-100 text-amber-800',
                                        'approved' => 'bg-emerald-100 text-emerald-800',
                                        'rejected' => 'bg-rose-100 text-rose-800',
                                        'settled' => 'bg-violet-100 text-violet-800',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ $claim->claim_number }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <div class="font-semibold text-slate-800">{{ $claim->policy->policy_number ?? '-' }}</div>
                                        <div class="text-slate-500">{{ $claim->policy->client->full_name ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $claim->claimType->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm font-mono text-slate-700">{{ $claim->policy->vehicle_plate ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ optional($claim->incident_date)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">
                                        {{ $claim->amount_claimed !== null ? number_format((float) $claim->amount_claimed, 2) . ' ' . __('DH') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm font-semibold text-slate-900">
                                        {{ $claim->amount_settled !== null ? number_format((float) $claim->amount_settled, 2) . ' ' . __('DH') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusColor }}">
                                            {{ $claim->status_label }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center text-sm">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('claims.show', $claim) }}" class="rounded-md border border-slate-300 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                {{ __('Afficher') }}
                                            </a>
                                            <a href="{{ route('claims.edit', $claim) }}" class="rounded-md border border-sky-200 bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-100">
                                                {{ __('Modifier') }}
                                            </a>
                                            <form action="{{ route('claims.destroy', $claim) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Confirmer la suppression ?') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                                    {{ __('Supprimer') }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-4 py-10 text-center text-sm text-slate-500">
                                        {{ __('Aucun sinistre enregistré') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 px-4 py-3">
                    {{ $claims->links() }}
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
