<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-800">{{ __('Paramètres système') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Gérer les données de base et les options d\'application') }}</p>
            </div>
        </div>
    </x-slot>

    @php
        $managementLinks = [
            [
                'title' => __('Attestations'),
                'description' => __('Gérer le stock d\'attestations, les numéroter et suivre la quantité restante pour chaque type d\'assurance'),
                'route' => route('certificate-inventory.index'),
                'icon' => '📜',
                'color' => 'emerald',
            ],
            [
                'title' => __('Configuration initiale'),
                'description' => __('Saisir les comptes, soldes d\'ouverture et anciennes dettes avant le démarrage'),
                'route' => route('setup.initial-data.index'),
                'icon' => '🧩',
                'color' => 'cyan',
            ],
            [
                'title' => __('Assureurs'),
                'description' => __('Ajouter et modifier des compagnies d\'assurance partenaires'),
                'route' => route('insurance-companies.index'),
                'icon' => '🏢',
                'color' => 'blue',
            ],
            [
                'title' => __('Types d\'assurance'),
                'description' => __('Gestion des types et des taux de profit'),
                'route' => route('insurance-types.index'),
                'icon' => '📋',
                'color' => 'green',
            ],
            [
                'title' => __('Dépenses'),
                'description' => __('Salaires, loyer, services et dépenses de l\'agence'),
                'route' => route('expenses.index'),
                'icon' => '💸',
                'color' => 'rose',
            ],
            [
                'title' => __('Assurés'),
                'description' => __('Liste des assurés et leurs données'),
                'route' => route('clients.index'),
                'icon' => '👤',
                'color' => 'cyan',
            ],
            [
                'title' => __('Polices'),
                'description' => __('Afficher et gérer les polices d\'assurance'),
                'route' => route('policies.index'),
                'icon' => '📄',
                'color' => 'amber',
            ],
            [
                'title' => __('Types de sinistres'),
                'description' => __('Bris de glace, collision, accident corporel et autres'),
                'route' => route('claim-types.index'),
                'icon' => '🚨',
                'color' => 'orange',
            ],
            [
                'title' => __('Utilisateurs'),
                'description' => __('Gérer les employés et les autorisations d\'accès à partir d\'un seul endroit'),
                'route' => route('employees.index'),
                'secondary_route' => route('user-permissions.index'),
                'icon' => '👥',
                'color' => 'violet',
            ],
        ];

        $colorClasses = [
            'blue' => ['border' => 'border-blue-500', 'text' => 'text-blue-600', 'hover' => 'group-hover:text-blue-600'],
            'green' => ['border' => 'border-green-500', 'text' => 'text-green-600', 'hover' => 'group-hover:text-green-600'],
            'emerald' => ['border' => 'border-emerald-500', 'text' => 'text-emerald-600', 'hover' => 'group-hover:text-emerald-600'],
            'rose' => ['border' => 'border-rose-500', 'text' => 'text-rose-600', 'hover' => 'group-hover:text-rose-600'],
            'cyan' => ['border' => 'border-cyan-500', 'text' => 'text-cyan-600', 'hover' => 'group-hover:text-cyan-600'],
            'amber' => ['border' => 'border-amber-500', 'text' => 'text-amber-600', 'hover' => 'group-hover:text-amber-600'],
            'orange' => ['border' => 'border-orange-500', 'text' => 'text-orange-600', 'hover' => 'group-hover:text-orange-600'],
            'violet' => ['border' => 'border-violet-500', 'text' => 'text-violet-600', 'hover' => 'group-hover:text-violet-600'],
        ];
    @endphp

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700">
                    <ul class="space-y-1 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section>
                <div class="mb-4">
                    <h3 class="text-lg font-bold text-slate-800">{{ __('Gestion des données de base') }}</h3>
                    <p class="text-sm text-slate-500">{{ __('Liens rapides vers les modules principaux') }}</p>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                    @foreach($managementLinks as $link)
                        @php($classes = $colorClasses[$link['color']])
                        <div class="group flex min-h-32 flex-col justify-between rounded-xl border border-slate-200 border-r-4 {{ $classes['border'] }} bg-white p-5 shadow-sm transition hover:shadow-md">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h4 class="font-bold text-slate-800 {{ $classes['hover'] }}">{{ $link['title'] }}</h4>
                                    <p class="mt-2 text-sm leading-6 text-slate-500">{{ $link['description'] }}</p>
                                </div>
                                <span class="text-2xl">{{ $link['icon'] }}</span>
                            </div>
                            <div class="mt-4 flex flex-wrap gap-2 text-xs font-bold">
                                <a href="{{ $link['route'] }}" class="{{ $classes['text'] }} hover:underline">
                                    {{ isset($link['secondary_route']) ? __('Gestion des utilisateurs') : __('Ouvrir') }}
                                </a>
                                @isset($link['secondary_route'])
                                    <span class="text-slate-300">|</span>
                                    <a href="{{ $link['secondary_route'] }}" class="text-slate-600 hover:underline">
                                        {{ __('Permissions') }}
                                    </a>
                                @endisset
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">
                <div class="rounded-xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
                    <div class="border-b border-slate-200 px-6 py-4">
                        <h3 class="text-lg font-bold text-slate-800">{{ __('Paramètres généraux') }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Ces valeurs affectent les alertes et le calcul des frais de fractionnement') }}</p>
                    </div>

                    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="space-y-6 p-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                            <div class="md:col-span-2">
                                <label for="company_name" class="block text-sm font-bold text-slate-700">{{ __('Nom de l\'agence') }}</label>
                                <input
                                    type="text"
                                    name="settings[company_name]"
                                    id="company_name"
                                    value="{{ old('settings.company_name', $settings['company_name']) }}"
                                    class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                                >
                            </div>

                            <div class="md:col-span-2">
                                <label for="company_logo" class="block text-sm font-bold text-slate-700">{{ __('Logo') }}</label>
                                <input
                                    type="file"
                                    name="company_logo"
                                    id="company_logo"
                                    accept=".png,.jpg,.jpeg,.webp"
                                    class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                                >
                                <p class="mt-1 text-xs text-slate-500">{{ __('Vous pouvez télécharger le logo de l\'agence pour qu\'il apparaisse dans l\'application') }}</p>

                                @if(!empty($settings['company_logo_url']))
                                    <div class="mt-3 rounded-lg border border-slate-200 bg-slate-50 p-3">
                                        <img src="{{ $settings['company_logo_url'] }}" alt="{{ __('Logo actuel') }}" class="h-16 w-auto object-contain">
                                        <label class="mt-3 inline-flex items-center gap-2 text-sm text-slate-700">
                                            <input type="checkbox" name="remove_company_logo" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                            <span>{{ __('Supprimer le logo actuel') }}</span>
                                        </label>
                                    </div>
                                @endif
                            </div>

                            <div>
                                <label for="reminder_days" class="block text-sm font-bold text-slate-700">{{ __('Jours de rappel avant expiration') }}</label>
                                <input
                                    type="number"
                                    name="settings[reminder_days_before]"
                                    id="reminder_days"
                                    min="1"
                                    max="90"
                                    value="{{ old('settings.reminder_days_before', $settings['reminder_days_before']) }}"
                                    class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                                >
                                <p class="mt-1 text-xs text-slate-500">{{ __('Nombre de jours avant expiration de la police pour afficher l\'alerte') }}</p>
                            </div>

                            <div>
                                <label for="fee_4x" class="block text-sm font-bold text-slate-700">{{ __('Frais 4x') }}</label>
                                <input
                                    type="number"
                                    name="settings[installment_fee_4x]"
                                    id="fee_4x"
                                    min="0"
                                    step="0.01"
                                    value="{{ old('settings.installment_fee_4x', $settings['installment_fee_4x']) }}"
                                    class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                                >
                            </div>

                            <div>
                                <label for="fee_3x" class="block text-sm font-bold text-slate-700">{{ __('Frais 3x') }}</label>
                                <input
                                    type="number"
                                    name="settings[installment_fee_3x]"
                                    id="fee_3x"
                                    min="0"
                                    step="0.01"
                                    value="{{ old('settings.installment_fee_3x', $settings['installment_fee_3x']) }}"
                                    class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                                >
                            </div>

                            <div>
                                <label for="fee_2x" class="block text-sm font-bold text-slate-700">{{ __('Frais 2x') }}</label>
                                <input
                                    type="number"
                                    name="settings[installment_fee_2x]"
                                    id="fee_2x"
                                    min="0"
                                    step="0.01"
                                    value="{{ old('settings.installment_fee_2x', $settings['installment_fee_2x']) }}"
                                    class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                                >
                            </div>
                        </div>

                        <div class="border-t border-slate-200 pt-5">
                            <button type="submit" class="inline-flex items-center rounded-lg bg-sky-600 px-6 py-2 font-bold text-white transition hover:bg-sky-700">
                                {{ __('Enregistrer') }}
                            </button>
                        </div>
                    </form>
                </div>

                <aside class="space-y-6">
                    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-200 px-6 py-4">
                            <h3 class="text-lg font-bold text-slate-800">{{ __('Résumé rapide') }}</h3>
                        </div>
                        <div class="space-y-4 p-6">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-slate-500">{{ __('Jours de rappel') }}</span>
                                <span class="font-bold text-slate-800">{{ $settings['reminder_days_before'] }} {{ __('jour') }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-slate-500">{{ __('Frais 4x') }}</span>
                                <span class="font-bold text-slate-800">{{ number_format($settings['installment_fee_4x'], 2) }} {{ __('DH') }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-slate-500">{{ __('Frais 3x') }}</span>
                                <span class="font-bold text-slate-800">{{ number_format($settings['installment_fee_3x'], 2) }} {{ __('DH') }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-slate-500">{{ __('Frais 2x') }}</span>
                                <span class="font-bold text-slate-800">{{ number_format($settings['installment_fee_2x'], 2) }} {{ __('DH') }}</span>
                            </div>
                            <div class="border-t border-slate-200 pt-4 text-sm leading-6 text-slate-500">
                                {{ __('Utilisez les liens ci-dessus pour gérer les tables de base et utilisez ce formulaire pour modifier uniquement les valeurs globales') }}.
                            </div>
                        </div>
                    </div>
                </aside>
            </section>
        </div>
    </div>
</x-app-layout>
