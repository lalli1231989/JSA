@php
    $lowStockCount = $lowStockCount ?? 0;
@endphp

<nav x-data="{ open: false, profileOpen: false }" class="relative z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="shrink-0">
                    <x-application-logo class="h-9 w-auto object-contain" />
                </a>

                <div class="hidden items-center gap-5 sm:flex">
                    @if(auth()->user()->hasPermission('can_view_dashboard'))
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">{{ __('لوحة التحكم') }}</x-nav-link>
                    @endif
                    @if(auth()->user()->hasPermission('can_view_policies'))
                        <x-nav-link :href="route('policies.index')" :active="request()->routeIs('policies.*')">{{ __('البواليص') }}</x-nav-link>
                    @endif
                    @if(auth()->user()->hasPermission('can_view_clients'))
                        <x-nav-link :href="route('clients.index')" :active="request()->routeIs('clients.*')">{{ __('العملاء') }}</x-nav-link>
                    @endif
                    @if(auth()->user()->hasPermission('can_view_claims'))
                        <x-nav-link :href="route('claims.index')" :active="request()->routeIs('claims.*')">{{ __('المطالبات') }}</x-nav-link>
                    @endif
                    @if(auth()->user()->hasPermission('can_view_company_payments'))
                        <x-nav-link :href="route('company-payments.index')" :active="request()->routeIs('company-payments.*')">{{ __('أداءات الشركات') }}</x-nav-link>
                    @endif
                    @if(auth()->user()->hasPermission('can_view_reports'))
                        <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">{{ __('التقارير') }}</x-nav-link>
                    @endif
                    @if(auth()->user()->hasPermission('can_view_production_log'))
                        <x-nav-link :href="route('production-logs.index')" :active="request()->routeIs('production-logs.*')">{{ __('سجل الإنتاج') }}</x-nav-link>
                    @endif
                    @if(auth()->user()->role === 'admin')
                        <x-nav-link :href="route('settings.index')" :active="request()->routeIs('settings.*')">{{ __('الإعدادات') }}</x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden items-center gap-3 sm:flex">
                <div class="inline-flex overflow-hidden rounded-lg border border-slate-300 bg-white">
                    <form method="POST" action="{{ route('locale.update', 'ar') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 text-xs font-bold {{ app()->getLocale() === 'ar' ? 'bg-slate-800 text-white' : 'text-slate-700 hover:bg-slate-100' }}">AR</button>
                    </form>
                    <form method="POST" action="{{ route('locale.update', 'fr') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 text-xs font-bold {{ app()->getLocale() === 'fr' ? 'bg-slate-800 text-white' : 'text-slate-700 hover:bg-slate-100' }}">FR</button>
                    </form>
                </div>

                @if($lowStockCount > 0)
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('certificate-inventory.index') }}" class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">
                            {{ __('مخزون attestation auto') }}: {{ $lowStockCount }}
                        </a>
                    @else
                        <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">
                            {{ __('تنبيه مخزون attestation auto') }}: {{ $lowStockCount }}
                        </span>
                    @endif
                @endif

                <div class="relative">
                    <button
                        type="button"
                        @click="profileOpen = !profileOpen"
                        class="inline-flex items-center rounded-md border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none"
                    >
                        <span>{{ Auth::user()->full_name ?? Auth::user()->name }}</span>
                        <svg class="ms-2 h-4 w-4 transition" :class="{ 'rotate-180': profileOpen }" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.51a.75.75 0 01-1.08 0l-4.25-4.51a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div
                        x-show="profileOpen"
                        @click.outside="profileOpen = false"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute end-0 z-[60] mt-2 w-52 rounded-lg border border-slate-200 bg-white py-1 shadow-xl"
                    >
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                            {{ __('الملف الشخصي') }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-2 text-start text-sm font-semibold text-slate-700 hover:bg-slate-100">
                                {{ __('تسجيل الخروج') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = !open" class="inline-flex items-center justify-center rounded-md p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{ 'block': open, 'hidden': !open }" class="hidden border-t border-slate-200 bg-white sm:hidden">
        <div class="space-y-1 pb-3 pt-2">
            @if(auth()->user()->hasPermission('can_view_dashboard'))
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">{{ __('لوحة التحكم') }}</x-responsive-nav-link>
            @endif
            @if(auth()->user()->hasPermission('can_view_policies'))
                <x-responsive-nav-link :href="route('policies.index')" :active="request()->routeIs('policies.*')">{{ __('البواليص') }}</x-responsive-nav-link>
            @endif
            @if(auth()->user()->hasPermission('can_view_clients'))
                <x-responsive-nav-link :href="route('clients.index')" :active="request()->routeIs('clients.*')">{{ __('العملاء') }}</x-responsive-nav-link>
            @endif
            @if(auth()->user()->hasPermission('can_view_claims'))
                <x-responsive-nav-link :href="route('claims.index')" :active="request()->routeIs('claims.*')">{{ __('المطالبات') }}</x-responsive-nav-link>
            @endif
            @if(auth()->user()->hasPermission('can_view_company_payments'))
                <x-responsive-nav-link :href="route('company-payments.index')" :active="request()->routeIs('company-payments.*')">{{ __('أداءات الشركات') }}</x-responsive-nav-link>
            @endif
            @if(auth()->user()->hasPermission('can_view_reports'))
                <x-responsive-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">{{ __('التقارير') }}</x-responsive-nav-link>
            @endif
            @if(auth()->user()->hasPermission('can_view_production_log'))
                <x-responsive-nav-link :href="route('production-logs.index')" :active="request()->routeIs('production-logs.*')">{{ __('سجل الإنتاج') }}</x-responsive-nav-link>
            @endif
            @if(auth()->user()->role === 'admin')
                <x-responsive-nav-link :href="route('settings.index')" :active="request()->routeIs('settings.*')">{{ __('الإعدادات') }}</x-responsive-nav-link>
            @endif
        </div>

        <div class="border-t border-slate-200 px-4 py-3">
            <div class="font-semibold text-slate-800">{{ Auth::user()->full_name ?? Auth::user()->name }}</div>
            <div class="text-sm text-slate-500">{{ Auth::user()->email }}</div>

            <div class="mt-3 flex items-center gap-2">
                <form method="POST" action="{{ route('locale.update', 'ar') }}">
                    @csrf
                    <button type="submit" class="rounded-md border border-slate-300 px-3 py-1 text-xs font-bold {{ app()->getLocale() === 'ar' ? 'bg-slate-800 text-white' : 'text-slate-700' }}">AR</button>
                </form>
                <form method="POST" action="{{ route('locale.update', 'fr') }}">
                    @csrf
                    <button type="submit" class="rounded-md border border-slate-300 px-3 py-1 text-xs font-bold {{ app()->getLocale() === 'fr' ? 'bg-slate-800 text-white' : 'text-slate-700' }}">FR</button>
                </form>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">{{ __('الملف الشخصي') }}</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('تسجيل الخروج') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
