<x-guest-layout>
    @php
        $companyName = \App\Models\Setting::get('company_name', config('app.name', 'Wikatik'));
    @endphp

    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-slate-900">{{ $companyName }}</h1>
        <p class="mt-2 text-sm text-slate-500">{{ __('تسجيل الدخول إلى نظام إدارة التأمين') }}</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('البريد الإلكتروني')" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('كلمة السر')" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-sky-600 shadow-sm focus:ring-sky-500" name="remember">
                <span class="text-sm text-slate-600">{{ __('تذكرني') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-sky-700 hover:text-sky-800" href="{{ route('password.request') }}">
                    {{ __('نسيت كلمة السر؟') }}
                </a>
            @endif
        </div>

        <x-primary-button class="w-full">
            {{ __('تسجيل الدخول') }}
        </x-primary-button>
    </form>
</x-guest-layout>
