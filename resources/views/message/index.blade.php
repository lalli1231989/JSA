<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('الرسائل المرسلة') }}
            </h2>
            <a href="{{ route('messages.create') }}" class="bg-pink-600 hover:bg-pink-700 text-white font-bold py-2 px-4 rounded-lg shadow-lg transition duration-300">
                + {{ __('رسالة جديدة') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- جدول الرسائل -->
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('العميل') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('نوع الرسالة') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('المحتوى') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('طريقة الإرسال') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('تاريخ الإرسال') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('الحالة') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($messages as $message)
                            <tr class="hover:bg-gray-50 transition duration-200">
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $message->client->full_name ?? '-' }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @php
                                        $typeLabels = [
                                            'renewal_reminder' => 'تذكير تجديد',
                                            'payment_reminder' => 'تذكير دفع',
                                            'custom' => 'مخصص',
                                        ];
                                    @endphp
                                    <span class="px-2 py-1 text-xs rounded-full bg-pink-100 text-pink-800">
                                        {{ $typeLabels[$message->message_type] ?? $message->message_type }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 max-w-xs truncate">
                                    {{ $message->content }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @php
                                        $viaLabels = ['whatsapp' => 'واتساب', 'sms' => 'SMS', 'phone' => 'هاتف'];
                                    @endphp
                                    {{ $viaLabels[$message->sent_via] ?? $message->sent_via }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $message->sent_at ? $message->sent_at->format('Y-m-d H:i') : '-' }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $message->status == 'delivered' ? 'bg-green-100 text-green-800' : ($message->status == 'failed' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800') }}">
                                        {{ $message->status == 'delivered' ? 'تم التسليم' : ($message->status == 'failed' ? 'فشل' : 'تم الإرسال') }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    {{ __('لا توجد رسائل') }}
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    {{ $messages->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
