<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('تفاصيل التذكير') }}
            </h2>
            <a href="{{ route('reminders.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                {{ __('رجوع') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-8">

                    <div class="space-y-6">
                        <div>
                            <span class="text-gray-500 text-sm">{{ __('البوليصة') }}</span>
                            <p class="text-lg font-medium text-gray-900">{{ $reminder->policy->policy_number ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500 text-sm">{{ __('العميل') }}</span>
                            <p class="text-lg font-medium text-gray-900">{{ $reminder->policy->client->full_name ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500 text-sm">{{ __('نوع التذكير') }}</span>
                            <p class="text-lg font-medium">
                                <span class="px-2 py-1 text-xs rounded-full {{ $reminder->reminder_type == 'renewal' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $reminder->reminder_type == 'renewal' ? 'تجديد' : 'دفع' }}
                                </span>
                            </p>
                        </div>
                        <div>
                            <span class="text-gray-500 text-sm">{{ __('تاريخ التذكير') }}</span>
                            <p class="text-lg font-medium text-gray-900">{{ $reminder->reminder_date->format('Y-m-d') }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500 text-sm">{{ __('الرسالة') }}</span>
                            <p class="text-lg text-gray-900">{{ $reminder->message ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500 text-sm">{{ __('حالة الإشعار') }}</span>
                            <p class="text-lg font-medium">
                                @if($reminder->is_notified)
                                    <span class="text-green-600">✓ تم الإشعار {{ $reminder->notified_by == 'phone' ? 'هاتفياً' : 'برسالة' }}</span>
                                    <br><span class="text-sm text-gray-500">بواسطة: {{ $reminder->notifiedByUser->name ?? '-' }} في {{ $reminder->notified_at ? $reminder->notified_at->format('Y-m-d H:i') : '-' }}</span>
                                @else
                                    <span class="text-red-600">⚠ لم يُشعر بعد</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t flex justify-end gap-4">
                        <a href="{{ route('reminders.edit', $reminder) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                            {{ __('تعديل') }}
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
