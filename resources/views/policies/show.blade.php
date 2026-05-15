<x-app-layout>
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- بطاقة البوليصة -->
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="bg-gray-800 px-6 py-4 flex justify-between items-center">
                    <h2 class="text-xl font-bold text-white">{{ __('Détails de la police') }}</h2>
                    <span class="text-white/80 font-mono text-lg">{{ $policy->policy_number }}</span>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Assuré -->
                    <div class="md:col-span-2 bg-blue-50 rounded-lg p-4 border-r-4 border-blue-500">
                        <h3 class="text-lg font-bold text-blue-800 mb-3">{{ __('Informations de l\'assuré') }}</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                            <div><span class="text-gray-500">{{ __('Nom') }}:</span> <span class="font-bold text-gray-900">{{ $policy->client->full_name ?? '-' }}</span></div>
                            <div><span class="text-gray-500">{{ __('Téléphone') }}:</span> {{ $policy->client->phone ?? '-' }}</div>
                            <div><span class="text-gray-500">{{ __('Téléphone 2') }}:</span> {{ $policy->client->phone2 ?? '-' }}</div>
                            <div><span class="text-gray-500">CIN:</span> <span class="font-mono">{{ $policy->client->id_card_number ?? '-' }}</span></div>
                        </div>
                    </div>

                    <!-- Police -->
                    <div class="bg-green-50 rounded-lg p-4 border-r-4 border-green-500">
                        <h3 class="text-lg font-bold text-green-800 mb-3">{{ __('Police') }}</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between"><span class="text-gray-500">{{ __('Type') }}:</span> <span class="font-bold">{{ $policy->insuranceType->name ?? '-' }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">{{ __('Assureur') }}:</span> <span>{{ $policy->insuranceCompany->name ?? '-' }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">{{ __('Véhicule') }}:</span> <span class="font-mono font-bold">{{ $policy->vehicle_plate ?? '-' }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">{{ __('Date d\'effet') }}:</span> <span>{{ $policy->start_date->format('Y-m-d') }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">{{ __('Date d\'échéance') }}:</span> <span class="{{ $policy->end_date < now() ? 'text-red-600 font-bold' : '' }}">{{ $policy->end_date->format('Y-m-d') }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">{{ __('Statut') }}:</span> <span class="font-bold">{{ $policy->status }}</span></div>
                        </div>
                    </div>

                    <!-- المالية -->
                    <div class="bg-amber-50 rounded-lg p-4 border-r-4 border-amber-500">
                        <h3 class="text-lg font-bold text-amber-800 mb-3">{{ __('Finance') }}</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between"><span class="text-gray-500">{{ __('Prime') }}:</span> <span>{{ number_format($policy->price, 2) }} DH</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">{{ __('Frais de fractionnement') }}:</span> <span>{{ number_format($policy->installment_fees, 2) }} DH</span></div>
                            @if($policy->operation_fees > 0)
                            <div class="flex justify-between"><span class="text-gray-500">{{ __('Frais d\'opération') }}:</span> <span>{{ number_format($policy->operation_fees, 2) }} DH</span></div>
                            @endif
                            <div class="flex justify-between border-t pt-2"><span class="font-bold text-gray-700">{{ __('Total') }}:</span> <span class="font-bold text-amber-700 text-lg">{{ number_format($policy->total_amount, 2) }} DH</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">{{ __('Payé') }}:</span> <span class="text-green-600 font-bold">{{ number_format($policy->amount_paid, 2) }} DH</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">{{ __('Solde') }}:</span> <span class="text-red-600 font-bold text-lg">{{ number_format($policy->amount_remaining, 2) }} DH</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">{{ __('Statut de paiement') }}:</span> <span class="px-2 py-1 rounded text-xs font-bold {{ $policy->payment_status == 'paid' ? 'bg-green-100 text-green-800' : ($policy->payment_status == 'partial' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">{{ $policy->payment_status }}</span></div>
                        </div>
                    </div>

                    <!-- الدفعات المسجلة -->
                    @if($payments->count() > 0)
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-bold text-gray-700 mb-3">{{ __('Paiements enregistrés') }} ({{ $payments->count() }})</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-3 py-2 text-right text-xs font-bold">{{ __('Date') }}</th>
                                        <th class="px-3 py-2 text-right text-xs font-bold">{{ __('Montant') }}</th>
                                        <th class="px-3 py-2 text-right text-xs font-bold">{{ __('Méthode') }}</th>
                                        <th class="px-3 py-2 text-right text-xs font-bold">{{ __('Enregistré par') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($payments as $pay)
                                    <tr>
                                        <td class="px-3 py-2">{{ $pay->payment_date->format('Y-m-d') }}</td>
                                        <td class="px-3 py-2 font-bold text-green-600">{{ number_format($pay->amount, 2) }} DH</td>
                                        <td class="px-3 py-2">{{ $pay->payment_method_label }}</td>
                                        <td class="px-3 py-2 text-gray-500">{{ $pay->creator->full_name ?? '-' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                    <!-- ملاحظات -->
                    @if($policy->notes)
                    <div class="md:col-span-2 bg-yellow-50 rounded-lg p-4">
                        <h3 class="text-sm font-bold text-yellow-800 mb-2">{{ __('Notes') }}</h3>
                        <p class="text-sm text-gray-700 whitespace-pre-line">{{ $policy->notes }}</p>
                    </div>
                    @endif

                </div>
            </div>

            <!-- أزرار العمليات -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-700 mb-4 text-center">{{ __('Opérations disponibles') }}</h3>

                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3">

                    @if($canRenew)
                    <a href="{{ route('policies.renew', $policy) }}" class="bg-green-500 hover:bg-green-600 text-white text-center font-bold py-3 px-4 rounded-lg shadow transition">
                        {{ __('Renouvellement') }}
                    </a>
                    @endif

                    @if($canChangePolicy)
                    <a href="{{ route('policies.change', $policy) }}" class="bg-orange-500 hover:bg-orange-600 text-white text-center font-bold py-3 px-4 rounded-lg shadow transition">
                        {{ __('Modification') }}
                    </a>
                    @endif

                    @if($canChangeVehicle)
                    <a href="{{ route('policies.change-vehicle', $policy) }}" class="bg-purple-500 hover:bg-purple-600 text-white text-center font-bold py-3 px-4 rounded-lg shadow transition">
                        {{ __('Changement de véhicule') }}
                    </a>
                    @endif

                    @if($canChangePlate)
                    <a href="{{ route('policies.change-plate', $policy) }}" class="bg-pink-500 hover:bg-pink-600 text-white text-center font-bold py-3 px-4 rounded-lg shadow transition">
                        {{ __('Changement d\'immatriculation') }}
                    </a>
                    @endif

                    @if($canCancel)
                    <a href="{{ route('policies.cancel', $policy) }}" class="bg-red-500 hover:bg-red-600 text-white text-center font-bold py-3 px-4 rounded-lg shadow transition">
                        {{ __('Résiliation') }}
                    </a>
                    @endif

                    @if($canTerminate)
                    <a href="{{ route('policies.terminate', $policy) }}" class="bg-gray-600 hover:bg-gray-700 text-white text-center font-bold py-3 px-4 rounded-lg shadow transition">
                        {{ __('Annulation') }}
                    </a>
                    @endif

                    @if($canPay)
                    <a href="{{ route('policies.payment', $policy) }}" class="bg-amber-500 hover:bg-amber-600 text-white text-center font-bold py-3 px-4 rounded-lg shadow transition">
                        {{ __('Paiement') }}
                    </a>
                    @endif

                </div>

                @if(!$canRenew && !$canChangePolicy && !$canChangeVehicle && !$canChangePlate && !$canCancel && !$canTerminate && !$canPay)
                <p class="text-center text-gray-500 mt-4">{{ __('Aucune opération disponible') }}</p>
                @endif
            </div>

            <!-- رجوع -->
            <div class="flex justify-between">
                <a href="{{ route('policies.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg">
                    {{ __('Retour') }}
                </a>
                <a href="{{ route('policies.edit', $policy) }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded-lg">
                    {{ __('Modifier') }}
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
