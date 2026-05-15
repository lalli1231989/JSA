<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-slate-800">{{ __('Tableau de bord') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Vue rapide sur la production et la finance') }}</p>
            </div>

            <form action="{{ route('policies.index') }}" method="GET" class="flex w-full max-w-2xl items-center gap-2">
                <div class="relative flex-1">
                    <input
                        type="text"
                        name="search"
                        placeholder="{{ __('Rechercher par Attestation, CIN, Police ou véhicule...') }}"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm shadow-sm focus:border-sky-500 focus:ring-1 focus:ring-sky-500"
                    >
                </div>
                <button type="submit" class="inline-flex items-center rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">
                    {{ __('Recherche') }}
                </button>
            </form>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        @if($role === 'admin')
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Total des polices') }}</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($totalPolicies) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Actif') }}</div>
                    <div class="mt-2 text-2xl font-bold text-emerald-700">{{ number_format($activePolicies) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Expiré') }}</div>
                    <div class="mt-2 text-2xl font-bold text-rose-700">{{ number_format($expiredPolicies) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Assurés') }}</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($totalClients) }}</div>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Total des primes') }}</div>
                    <div class="mt-2 text-xl font-bold text-slate-900">{{ number_format($totalRevenue, 2) }} {{ __('DH') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Payé') }}</div>
                    <div class="mt-2 text-xl font-bold text-emerald-700">{{ number_format($totalPaid, 2) }} {{ __('DH') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Solde') }}</div>
                    <div class="mt-2 text-xl font-bold text-amber-700">{{ number_format($totalPending + $totalDebt, 2) }} {{ __('DH') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Dépenses') }}</div>
                    <div class="mt-2 text-xl font-bold text-rose-700">{{ number_format($totalExpenses, 2) }} {{ __('DH') }}</div>
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-base font-semibold text-slate-800">{{ __('Caisses') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Soldes actuels et mouvements du jour') }}</p>
                </div>

                <div class="grid grid-cols-1 gap-4 border-b border-slate-200 px-6 py-4 md:grid-cols-3">
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-3 text-center">
                        <div class="text-xs font-semibold text-slate-500">{{ __('Entrées du jour') }}</div>
                        <div class="mt-1 text-lg font-bold text-emerald-700">{{ number_format($todayCashIn, 2) }} {{ __('DH') }}</div>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-3 text-center">
                        <div class="text-xs font-semibold text-slate-500">{{ __('Sorties du jour') }}</div>
                        <div class="mt-1 text-lg font-bold text-rose-700">{{ number_format($todayCashOut, 2) }} {{ __('DH') }}</div>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-3 text-center">
                        <div class="text-xs font-semibold text-slate-500">{{ __('Net') }}</div>
                        <div class="mt-1 text-lg font-bold {{ $todayCashNet >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">{{ number_format($todayCashNet, 2) }} {{ __('DH') }}</div>
                    </div>
                </div>

                <div class="p-6">
                    @if($cashBoxes->count() > 0)
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                            @foreach($cashBoxes as $cashBox)
                                @php
                                    $movement = $todayCashMovements->get($cashBox->id);
                                    $boxIn = (float) ($movement->total_in ?? 0);
                                    $boxOut = (float) ($movement->total_out ?? 0);
                                    $boxNet = $boxIn - $boxOut;
                                @endphp
                                <div class="rounded-lg border border-slate-200 bg-white p-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <div class="font-semibold text-slate-800">{{ __($cashBox->name) }}</div>
                                            <div class="text-xs text-slate-500">{{ $cashBox->type_label }}</div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-xs text-slate-500">{{ __('Solde courant') }}</div>
                                            <div class="font-semibold text-sky-700">{{ number_format($cashBox->current_balance, 2) }} {{ __('DH') }}</div>
                                        </div>
                                    </div>
                                    <div class="mt-4 grid grid-cols-3 gap-2 text-center text-xs">
                                        <div class="rounded border border-slate-200 bg-slate-50 p-2">
                                            <div class="font-semibold text-emerald-700">{{ number_format($boxIn, 2) }}</div>
                                            <div class="text-slate-500">{{ __('Entrée') }}</div>
                                        </div>
                                        <div class="rounded border border-slate-200 bg-slate-50 p-2">
                                            <div class="font-semibold text-rose-700">{{ number_format($boxOut, 2) }}</div>
                                            <div class="text-slate-500">{{ __('Sortie') }}</div>
                                        </div>
                                        <div class="rounded border border-slate-200 bg-slate-50 p-2">
                                            <div class="font-semibold {{ $boxNet >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">{{ number_format($boxNet, 2) }}</div>
                                            <div class="text-slate-500">{{ __('Net') }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">
                            {{ __('Aucune caisse active') }}
                        </div>
                    @endif
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-base font-semibold text-slate-800">{{ __('Budget général') }}</h3>
                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <div class="text-xs font-semibold text-slate-500">{{ __('Total des commissions (revenus)') }}</div>
                        <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($totalProfit, 2) }} {{ __('DH') }}</div>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <div class="text-xs font-semibold text-slate-500">{{ __('Total des dépenses') }}</div>
                        <div class="mt-2 text-2xl font-bold text-rose-700">{{ number_format($totalExpenses, 2) }} {{ __('DH') }}</div>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <div class="text-xs font-semibold text-slate-500">{{ __('Bénéfice net') }}</div>
                        <div class="mt-2 text-2xl font-bold {{ $netProfit >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">{{ number_format($netProfit, 2) }} {{ __('DH') }}</div>
                    </div>
                </div>
            </section>
        @else
            <section class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                <h3 class="text-base font-semibold text-slate-800">{{ __('Résumé du jour') }} {{ now()->format('d/m/Y') }}</h3>
            </section>

            <section class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-6">
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Total des opérations') }}</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900">{{ $todayCount }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Création') }}</div>
                    <div class="mt-2 text-2xl font-bold text-emerald-700">{{ $todayNew }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Renouvellement') }}</div>
                    <div class="mt-2 text-2xl font-bold text-sky-700">{{ $todayRenew }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Changement') }}</div>
                    <div class="mt-2 text-2xl font-bold text-amber-700">{{ $todayChange }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Résiliation') }}</div>
                    <div class="mt-2 text-2xl font-bold text-rose-700">{{ $todayCancel }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Paiements') }}</div>
                    <div class="mt-2 text-2xl font-bold text-violet-700">{{ $todayPayment }}</div>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Montant total') }}</div>
                    <div class="mt-2 text-xl font-bold text-slate-900">{{ number_format(abs($todayAmount), 2) }} {{ __('DH') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Payé') }}</div>
                    <div class="mt-2 text-xl font-bold text-emerald-700">{{ number_format($todayPaid, 2) }} {{ __('DH') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Solde') }}</div>
                    <div class="mt-2 text-xl font-bold text-amber-700">{{ number_format(max(0, $todayRemaining), 2) }} {{ __('DH') }}</div>
                </div>
            </section>

            <section x-data="{ showCashBox: false }" class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-200 px-6 py-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-slate-800">{{ __('Caisse du jour') }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Mouvements des caisses enregistrés aujourd\'hui') }}</p>
                    </div>
                    <button type="button" @click="showCashBox = !showCashBox" class="inline-flex items-center rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">
                        <span x-text="showCashBox ? '{{ __('Masquer la caisse du jour') }}' : '{{ __('Afficher la caisse du jour') }}'"></span>
                    </button>
                </div>
                <div x-show="showCashBox" x-cloak class="p-6">
                    @if($todayCashMovements->count() > 0)
                        <div class="mb-4 grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4 text-center">
                                <div class="text-xs font-semibold text-slate-500">{{ __('Entrées du jour') }}</div>
                                <div class="mt-2 text-xl font-bold text-emerald-700">{{ number_format($todayCashIn, 2) }} {{ __('DH') }}</div>
                            </div>
                            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4 text-center">
                                <div class="text-xs font-semibold text-slate-500">{{ __('Sorties du jour') }}</div>
                                <div class="mt-2 text-xl font-bold text-rose-700">{{ number_format($todayCashOut, 2) }} {{ __('DH') }}</div>
                            </div>
                            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4 text-center">
                                <div class="text-xs font-semibold text-slate-500">{{ __('Net') }}</div>
                                <div class="mt-2 text-xl font-bold {{ $todayCashNet >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">{{ number_format($todayCashNet, 2) }} {{ __('DH') }}</div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                            @foreach($cashBoxes as $cashBox)
                                @php
                                    $movement = $todayCashMovements->get($cashBox->id);
                                    $boxIn = (float) ($movement->total_in ?? 0);
                                    $boxOut = (float) ($movement->total_out ?? 0);
                                    $boxNet = $boxIn - $boxOut;
                                @endphp
                                @if($boxIn > 0 || $boxOut > 0)
                                    <div class="rounded-lg border border-slate-200 bg-white p-4">
                                        <div class="mb-3 flex items-center justify-between gap-3">
                                            <div>
                                                <div class="font-semibold text-slate-800">{{ __($cashBox->name) }}</div>
                                                <div class="text-xs text-slate-500">{{ $cashBox->type_label }}</div>
                                            </div>
                                            <div class="text-sm font-semibold {{ $boxNet >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">{{ number_format($boxNet, 2) }} {{ __('DH') }}</div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 text-center text-xs">
                                            <div class="rounded border border-slate-200 bg-slate-50 p-2">
                                                <div class="font-semibold text-emerald-700">{{ number_format($boxIn, 2) }}</div>
                                                <div class="text-slate-500">{{ __('Entrée') }}</div>
                                            </div>
                                            <div class="rounded border border-slate-200 bg-slate-50 p-2">
                                                <div class="font-semibold text-rose-700">{{ number_format($boxOut, 2) }}</div>
                                                <div class="text-slate-500">{{ __('Sortie') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">
                            {{ __('Aucun mouvement financier enregistré aujourd\'hui') }}
                        </div>
                    @endif
                </div>
            </section>
        @endif

        @if($upcomingRenewals->count() > 0)
            <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">
                    <h3 class="text-base font-semibold text-slate-800">{{ __('Polices expirant dans 30 jours') }}</h3>
                </div>
                <div class="space-y-3 p-6">
                    @foreach($upcomingRenewals as $policy)
                        <div class="flex flex-col gap-3 rounded-lg border border-slate-200 bg-white p-3 md:flex-row md:items-center md:justify-between">
                            <div class="text-sm text-slate-700">
                                <span class="font-semibold text-slate-900">{{ $policy->client->full_name ?? __('Sans assuré') }}</span>
                                <span class="mx-2 text-slate-400">|</span>
                                <span>{{ $policy->policy_number }}</span>
                                <span class="mx-2 text-slate-400">|</span>
                                <span>{{ $policy->insuranceType->name ?? '-' }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">{{ $policy->end_date->diffInDays(now()) }} {{ __('jour') }}</span>
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $policy->end_date->format('Y-m-d') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
