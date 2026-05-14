<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">الملف الشخصي</h2>
            <p class="text-sm text-gray-500 mt-1">تحديث بيانات الحساب وكلمة السر</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-2xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-2xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            <aside class="bg-white shadow sm:rounded-lg p-6 h-fit">
                <h3 class="text-lg font-bold text-gray-800">معلومات الحساب</h3>
                <div class="mt-5 space-y-4 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">الاسم</span>
                        <span class="font-bold text-gray-800">{{ $user->full_name ?? $user->name }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">البريد</span>
                        <span class="font-bold text-gray-800">{{ $user->email }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">الهاتف</span>
                        <span class="font-bold text-gray-800">{{ $user->phone ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">الدور</span>
                        <span class="font-bold text-gray-800">{{ $user->role === 'admin' ? 'مدير' : 'موظف' }}</span>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t text-sm text-gray-500 leading-6">
                    إذا نسيت كلمة السر، استعمل رابط "نسيت كلمة السر" في صفحة الدخول أو اطلب من المدير إرسال رابط إعادة التعيين.
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
