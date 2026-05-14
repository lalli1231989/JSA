<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('التذكيرات') }}
            </h2>
            <a href="{{ route('reminders.create') }}" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg shadow-lg transition duration-300">
                + {{ __('تذكير جديد') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- فلاتر -->
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg mb-6 p-6">
                <form method="GET" action="{{ route('reminders.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <select name="type" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
                            <option value="">{{ __('كل الأنواع') }}</option>
                            <option value="renewal" {{ request('type') == 'renewal' ? 'selected' : '' }}>{{ __('تجديد') }}</option>
                            <option value="payment" {{ request('type') == 'payment' ? 'selected' : '' }}>{{ __('دفع') }}</option>
                        </select>
                    </div>
                    <div>
                        <select name="status" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
                            <option value="">{{ __('كل الحالات') }}</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('معلقة') }}</option>
                            <option value="notified" {{ request('status') == 'notified' ? 'selected' : '' }}>{{ __('تم الإشعار') }}</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                        {{ __('بحث') }}
                    </button>
                </form>
            </div>

            <!-- بطاقات التذكيرات -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($reminders as $reminder)
                <div class="bg-white overflow-hidden shadow-lg rounded-lg border-l-4 {{ $reminder->is_notified ? 'border-green-500' : 'border-red-500' }}">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $reminder->reminder_type == 'renewal' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $reminder->reminder_type == 'renewal' ? __('تجديد') : __('دفع') }}
                                </span>
                                @if($reminder->is_hidden)
                                    <span class="ml-2 px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">
                                        {{ __('مخفي') }}
                                    </span>
                                @endif
                            </div>
                            <div class="text-sm text-gray-500">
                                {{ $reminder->reminder_date }}
                            </div>
                        </div>

                        <h3 class="text-lg font-semibold text-gray-900 mb-2">
                            {{ $reminder->policy->policy_number ?? '-' }}
                        </h3>

                        <p class="text-sm text-gray-600 mb-4">
                            {{ $reminder->message ?? __('بوليصة تنتهي قريباً') }}
                        </p>

                        <div class="flex justify-between items-center">
                            <div class="text-sm text-gray-500">
                                @if($reminder->is_notified)
                                    <span class="text-green-600">✓ {{ __('تم الإشعار') }} {{ $reminder->notified_by == 'phone' ? 'هاتفياً' : 'برسالة' }}</span>
                                @else
                                    <span class="text-red-600">⚠ {{ __('لم يُشعر بعد') }}</span>
                                @endif
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('reminders.edit', $reminder) }}" class="text-blue-600 hover:text-blue-900 text-sm">{{ __('تعديل') }}</a>
                                @if(!$reminder->is_notified)
                                <form action="{{ route('reminders.update', $reminder) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="is_notified" value="1">
                                    <input type="hidden" name="notified_by" value="phone">
                                    <button type="submit" class="text-green-600 hover:text-green-900 text-sm">{{ __('تم الإشعار') }}</button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-8 text-gray-500">
                    {{ __('لا توجد تذكيرات') }}
                </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $reminders->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
