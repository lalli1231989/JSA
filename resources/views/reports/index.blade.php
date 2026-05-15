<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">{{ __('Rapports') }}</h2>
                    <p class="text-sm text-gray-500">{{ __('Rapports mensuels détaillés pour impression et révision comptable') }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('reports.print-detailed', ['type' => 'company-payments'] + request()->query()) }}" target="_blank" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">{{ __('Imprimer paiements assureurs') }}</a>
                    <a href="{{ route('reports.print-detailed', ['type' => 'expenses'] + request()->query()) }}" target="_blank" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">{{ __('Imprimer dépenses') }}</a>
                    <a href="{{ route('reports.print-detailed', ['type' => 'cancellations'] + request()->query()) }}" target="_blank" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">{{ __('Imprimer résiliations') }}</a>
                    <a href="{{ route('reports.print-detailed', ['type' => 'claims'] + request()->query()) }}" target="_blank" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">{{ __('Imprimer sinistres') }}</a>
                </div>
            </div>

            <form method="GET" class="grid grid-cols-1 gap-4 rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-4 xl:grid-cols-7">
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Du') }}</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="mt-1 block w-full border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Au') }}</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="mt-1 block w-full border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Assureur') }}</label>
                    <select name="company_id" class="mt-1 block w-full border-gray-300 rounded-md">
                        <option value="">{{ __('Tous les assureurs') }}</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Type d\'assurance') }}</label>
                    <select name="insurance_type_id" class="mt-1 block w-full border-gray-300 rounded-md">
                        <option value="">{{ __('Tous') }}</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}" {{ request('insurance_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Statut de paiement') }}</label>
                    <select name="payment_status" class="mt-1 block w-full border-gray-300 rounded-md">
                        <option value="">{{ __('Tous') }}</option>
                        <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>{{ __('Payé') }}</option>
                        <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>{{ __('En attente') }}</option>
                        <option value="partial" {{ request('payment_status') == 'partial' ? 'selected' : '' }}>{{ __('Partiel') }}</option>
                        <option value="debt" {{ request('payment_status') == 'debt' ? 'selected' : '' }}>{{ __('Dette') }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Caisse') }}</label>
                    <select name="cash_box_id" class="mt-1 block w-full border-gray-300 rounded-md">
                        <option value="">{{ __('Toutes les caisses') }}</option>
                        @foreach($cashBoxes as $cashBox)
                            <option value="{{ $cashBox->id }}" {{ request('cash_box_id') == $cashBox->id ? 'selected' : '' }}>{{ $cashBox->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Statut sinistre') }}</label>
                    <select name="claim_status" class="mt-1 block w-full border-gray-300 rounded-md">
                        <option value="">{{ __('Tous') }}</option>
                        <option value="reported" {{ request('claim_status') == 'reported' ? 'selected' : '' }}>{{ __('Déclaré') }}</option>
                        <option value="under_review" {{ request('claim_status') == 'under_review' ? 'selected' : '' }}>{{ __('En révision') }}</option>
                        <option value="approved" {{ request('claim_status') == 'approved' ? 'selected' : '' }}>{{ __('Approuvé') }}</option>
                        <option value="rejected" {{ request('claim_status') == 'rejected' ? 'selected' : '' }}>{{ __('Rejeté') }}</option>
                        <option value="settled" {{ request('claim_status') == 'settled' ? 'selected' : '' }}>{{ __('Réglé') }}</option>
                    </select>
                </div>
                <div class="md:col-span-4 xl:col-span-7 flex gap-2">
                    <button type="submit" class="rounded-md bg-slate-800 px-6 py-2 text-sm font-semibold text-white hover:bg-slate-900">{{ __('Afficher le rapport') }}</button>
                    <a href="{{ route('reports.index') }}" class="rounded-md border border-slate-300 bg-white px-6 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('Réinitialiser') }}</a>
                </div>
            </form>

            <div class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-6 gap-4">
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Total des primes') }}</div>
                    <div class="text-xl font-bold text-slate-900">{{ number_format($totalAmount, 2) }} {{ __('DH') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Paiements assurés') }}</div>
                    <div class="text-xl font-bold text-slate-900">{{ number_format($totalPolicyPayments, 2) }} {{ __('DH') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Dépenses') }}</div>
                    <div class="text-xl font-bold text-slate-900">{{ number_format($totalExpenses, 2) }} {{ __('DH') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Paiements assureurs') }}</div>
                    <div class="text-xl font-bold text-slate-900">{{ number_format($totalCompanyPayments, 2) }} {{ __('DH') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Montant des sinistres') }}</div>
                    <div class="text-xl font-bold text-slate-900">{{ number_format($totalClaims, 2) }} {{ __('DH') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('Indemnisations') }}</div>
                    <div class="text-xl font-bold text-slate-900">{{ number_format($totalClaimsSettled, 2) }} {{ __('DH') }}</div>
                </div>
            </div>

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-800">{{ __('Paiements des assureurs') }}</h3>
                    <a href="{{ route('reports.print-detailed', ['type' => 'company-payments'] + request()->query()) }}" target="_blank" class="text-sm font-semibold text-sky-700 hover:underline">{{ __('Imprimer ce rapport') }}</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-3 text-right text-xs font-bold text-gray-500">{{ __('Date') }}</th>
                                <th class="px-3 py-3 text-right text-xs font-bold text-gray-500">{{ __('Assureur') }}</th>
                                <th class="px-3 py-3 text-right text-xs font-bold text-gray-500">{{ __('N° Opération') }}</th>
                                <th class="px-3 py-3 text-right text-xs font-bold text-gray-500">{{ __('Police') }}</th>
                                <th class="px-3 py-3 text-right text-xs font-bold text-gray-500">{{ __('Assuré') }}</th>
                                <th class="px-3 py-3 text-right text-xs font-bold text-gray-500">{{ __('Type') }}</th>
                                <th class="px-3 py-3 text-right text-xs font-bold text-gray-500">{{ __('Montant') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($companyPayments as $payment)
                                @foreach($payment->policies as $policy)
                                    @php
                                        $commissionRate = $policy->insuranceType->commission_rate ?? 0;
                                        $companyDue = $policy->total_amount - ($policy->price * ($commissionRate / 100));
                                    @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-3 py-3 text-sm">{{ optional($payment->payment_date)->format('Y-m-d') }}</td>
                                        <td class="px-3 py-3 text-sm">{{ $payment->company->name ?? '-' }}</td>
                                        <td class="px-3 py-3 text-sm font-mono">{{ $payment->bank_reference ?? '-' }}</td>
                                        <td class="px-3 py-3 text-sm font-medium">{{ $policy->policy_number }}</td>
                                        <td class="px-3 py-3 text-sm">{{ $policy->client->full_name ?? '-' }}</td>
                                        <td class="px-3 py-3 text-sm">{{ $policy->insuranceType->name ?? '-' }}</td>
                                        <td class="px-3 py-3 text-sm font-bold text-slate-900">{{ number_format($companyDue, 2) }} {{ __('DH') }}</td>
                                    </tr>
                                @endforeach
                            @empty
                                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">{{ __('Aucun paiement assureur') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-800">{{ __('Dépenses') }}</h3>
                    <a href="{{ route('reports.print-detailed', ['type' => 'expenses'] + request()->query()) }}" target="_blank" class="text-sm font-semibold text-sky-700 hover:underline">{{ __('Imprimer ce rapport') }}</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Date') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Titre') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Type') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Caisse') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Employé') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Montant') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($expenses as $expense)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm">{{ optional($expense->expense_date)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3 text-sm font-medium">{{ $expense->title }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $expense->category_label }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $expense->cashBox->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $expense->creator->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm font-bold text-slate-900">{{ number_format($expense->amount, 2) }} {{ __('DH') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">{{ __('Aucune dépense') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-800">{{ __('Résiliations et annulations') }}</h3>
                    <a href="{{ route('reports.print-detailed', ['type' => 'cancellations'] + request()->query()) }}" target="_blank" class="text-sm font-semibold text-sky-700 hover:underline">{{ __('Imprimer ce rapport') }}</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Date') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Opération') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Police') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Assuré') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Assureur') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Employé') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Notes') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($cancellationLogs as $log)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm">{{ optional($log->created_at)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $log->operation_type_label }}</td>
                                    <td class="px-4 py-3 text-sm font-medium">{{ $log->policy_number }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $log->client_name }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $log->insurance_company }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $log->creator->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $log->notes ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">{{ __('Aucune résiliation ou annulation') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-800">{{ __('Sinistres') }}</h3>
                    <a href="{{ route('reports.print-detailed', ['type' => 'claims'] + request()->query()) }}" target="_blank" class="text-sm font-semibold text-sky-700 hover:underline">{{ __('Imprimer ce rapport') }}</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('N° Sinistre') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Date du sinistre') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Date de déclaration') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Police') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Assuré') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Assureur') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Type') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Statut') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Montant') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($claims as $claim)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm font-medium">{{ $claim->claim_number }}</td>
                                    <td class="px-4 py-3 text-sm">{{ optional($claim->incident_date)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3 text-sm">{{ optional($claim->report_date)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $claim->policy->policy_number ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $claim->policy->client->full_name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $claim->policy->insuranceCompany->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $claim->claimType->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $claim->status_label }}</td>
                                    <td class="px-4 py-3 text-sm font-bold text-slate-900">{{ number_format($claim->amount_claimed ?? 0, 2) }} {{ __('DH') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="px-4 py-8 text-center text-gray-500">{{ __('Aucun sinistre') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
