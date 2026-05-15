<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-[95%] space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-800">{{ __('Polices') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Gestion des polices et recherche rapide par Attestation, Police ou véhicule') }}</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    @if(auth()->user()->hasPermission('can_create_policy'))
                        <a href="{{ route('policies.create') }}" class="inline-flex items-center rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-700">
                            {{ __('Ajouter une police') }}
                        </a>
                    @endif

                    @if(auth()->user()->hasPermission('can_export_policy'))
                        <a href="{{ route('reports.export') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            {{ __('Export Excel') }}
                        </a>
                    @endif
                </div>
            </div>

            @if(session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <section class="grid grid-cols-2 gap-3 md:grid-cols-4">
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Total des polices') }}</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($stats['total'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Actif') }}</div>
                    <div class="mt-2 text-2xl font-bold text-emerald-700">{{ number_format($stats['active'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Expiré') }}</div>
                    <div class="mt-2 text-2xl font-bold text-rose-700">{{ number_format($stats['expired'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Dettes') }}</div>
                    <div class="mt-2 text-2xl font-bold text-amber-700">{{ number_format($stats['debt'] ?? 0) }}</div>
                </div>
            </section>

            <form method="GET" action="{{ route('policies.index') }}" class="grid grid-cols-1 gap-4 rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-4">
                <div class="md:col-span-2">
                    <label for="search" class="block text-sm font-semibold text-slate-700">{{ __('Recherche rapide') }}</label>
                    <input
                        id="search"
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="{{ __('N° Attestation, N° Police, véhicule ou Assuré...') }}"
                        class="mt-1 block w-full rounded-lg border-slate-300"
                    >
                </div>

                <div>
                    <label for="status" class="block text-sm font-semibold text-slate-700">{{ __('Statut') }}</label>
                    <select id="status" name="status" class="mt-1 block w-full rounded-lg border-slate-300">
                        <option value="">{{ __('Tous') }}</option>
                        <option value="active" @selected(request('status') === 'active')>{{ __('Actif') }}</option>
                        <option value="expired" @selected(request('status') === 'expired')>{{ __('Expiré') }}</option>
                        <option value="renewed" @selected(request('status') === 'renewed')>{{ __('Renouvelé') }}</option>
                        <option value="cancelled" @selected(request('status') === 'cancelled')>{{ __('Résilié') }}</option>
                        <option value="terminated" @selected(request('status') === 'terminated')>{{ __('Annulé') }}</option>
                        <option value="debt" @selected(request('status') === 'debt')>{{ __('Dette') }}</option>
                    </select>
                </div>

                <div>
                    <label for="type" class="block text-sm font-semibold text-slate-700">{{ __('Type d\'assurance') }}</label>
                    <select id="type" name="type" class="mt-1 block w-full rounded-lg border-slate-300">
                        <option value="">{{ __('Tous') }}</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}" @selected((string) request('type') === (string) $type->id)>
                                {{ app()->getLocale() === 'fr' && !empty($type->name_fr) ? $type->name_fr : $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-4 flex flex-wrap gap-2">
                    <button type="submit" class="inline-flex items-center rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">
                        {{ __('Filtrer') }}
                    </button>
                    <a href="{{ route('policies.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        {{ __('Réinitialiser') }}
                    </a>
                </div>
            </form>

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('N° Police') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('N° Attestation') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Assuré') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Type d\'assurance') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Assureur') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Véhicule') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Prime') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Solde') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('Statut') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($policies as $policy)
                                @php
                                    $statusColor = match($policy->status) {
                                        'active' => 'bg-emerald-100 text-emerald-800',
                                        'expired' => 'bg-rose-100 text-rose-800',
                                        'renewed' => 'bg-sky-100 text-sky-800',
                                        'cancelled' => 'bg-slate-200 text-slate-700',
                                        'terminated' => 'bg-slate-200 text-slate-700',
                                        default => 'bg-slate-100 text-slate-700',
                                    };

                                    $statusLabel = match($policy->status) {
                                        'active' => __('Actif'),
                                        'expired' => __('Expiré'),
                                        'renewed' => __('Renouvelé'),
                                        'cancelled' => __('Résilié'),
                                        'terminated' => __('Annulé'),
                                        default => $policy->status,
                                    };
                                @endphp

                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ $policy->policy_number }}</td>
                                    <td class="px-4 py-3 text-sm font-mono text-slate-700">{{ $policy->certificate_number ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $policy->client->full_name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $policy->insuranceType->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $policy->insuranceCompany->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm font-mono text-slate-700">{{ $policy->vehicle_plate ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ number_format((float) $policy->total_amount, 2) }} {{ __('DH') }}</td>
                                    <td class="px-4 py-3 text-sm {{ (float) $policy->amount_remaining > 0 ? 'font-semibold text-amber-700' : 'text-slate-500' }}">
                                        {{ number_format((float) $policy->amount_remaining, 2) }} {{ __('DH') }}
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusColor }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center text-sm">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('policies.show', $policy) }}" class="rounded-md border border-slate-300 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                {{ __('Afficher') }}
                                            </a>

                                            @if(auth()->user()->hasPermission('can_edit_policy'))
                                                <a href="{{ route('policies.edit', $policy) }}" class="rounded-md border border-sky-200 bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-100">
                                                    {{ __('Modifier') }}
                                                </a>
                                            @endif

                                            @if(auth()->user()->hasPermission('can_renew_policy'))
                                                <a href="{{ route('policies.renew', $policy) }}" class="rounded-md border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">
                                                    {{ __('Renouvellement') }}
                                                </a>
                                            @endif

                                            @if(auth()->user()->hasPermission('can_delete_policy'))
                                                <form action="{{ route('policies.destroy', $policy) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Confirmer la suppression ?') }}')">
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
                                    <td colspan="10" class="px-4 py-10 text-center text-sm text-slate-500">
                                        {{ __('Aucune police enregistrée') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 px-4 py-3">
                    {{ $policies->links() }}
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
