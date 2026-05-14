<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-bold text-gray-800">استعادة كلمة السر</h1>
        <p class="mt-2 text-sm text-gray-600">
            أدخل بريدك الإلكتروني وسنرسل لك رابطًا مؤقتًا لتعيين كلمة سر جديدة.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <x-input-label for="email" value="البريد الإلكتروني" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">العودة لتسجيل الدخول</a>
            <x-primary-button>إرسال رابط الاستعادة</x-primary-button>
        </div>
    </form>
</x-guest-layout>
