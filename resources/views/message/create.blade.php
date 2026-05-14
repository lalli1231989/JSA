<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('إرسال رسالة جديدة') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-8">

                    <form method="POST" action="{{ route('messages.store') }}" class="space-y-6">
                        @csrf

                        <!-- العميل -->
                        <div>
                            <label for="client_id" class="block text-sm font-medium text-gray-700">{{ __('العميل') }} *</label>
                            <select name="client_id" id="client_id" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-pink-500 focus:ring-pink-500">
                                <option value="">{{ __('اختر عميلاً') }}</option>
                                @foreach(\App\Models\Client::all() as $client)
                                    <option value="{{ $client->id }}">{{ $client->full_name }} - {{ $client->phone }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- البوليصة (اختياري) -->
                        <div>
                            <label for="policy_id" class="block text-sm font-medium text-gray-700">{{ __('البوليصة') }} ({{ __('اختياري') }})</label>
                            <select name="policy_id" id="policy_id"
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-pink-500 focus:ring-pink-500">
                                <option value="">{{ __('اختر بوليصة') }}</option>
                                @foreach(\App\Models\Policy::all() as $policy)
                                    <option value="{{ $policy->id }}">{{ $policy->policy_number }} - {{ $policy->client->full_name ?? '-' }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- نوع الرسالة -->
                        <div>
                            <label for="message_type" class="block text-sm font-medium text-gray-700">{{ __('نوع الرسالة') }} *</label>
                            <select name="message_type" id="message_type" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-pink-500 focus:ring-pink-500">
                                <option value="renewal_reminder">{{ __('تذكير تجديد') }}</option>
                                <option value="payment_reminder">{{ __('تذكير دفع') }}</option>
                                <option value="custom">{{ __('مخصص') }}</option>
                            </select>
                        </div>

                        <!-- المحتوى -->
                        <div>
                            <label for="content" class="block text-sm font-medium text-gray-700">{{ __('نص الرسالة') }} *</label>
                            <textarea name="content" id="content" rows="4" required
                                      class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-pink-500 focus:ring-pink-500"
                                      placeholder="اكتب نص الرسالة هنا..."></textarea>
                        </div>

                        <!-- طريقة الإرسال -->
                        <div>
                            <label for="sent_via" class="block text-sm font-medium text-gray-700">{{ __('طريقة الإرسال') }} *</label>
                            <select name="sent_via" id="sent_via" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-pink-500 focus:ring-pink-500">
                                <option value="phone">{{ __('اتصال هاتفي') }}</option>
                                <option value="sms">{{ __('رسالة SMS') }}</option>
                                <option value="whatsapp">{{ __('واتساب') }}</option>
                            </select>
                        </div>

                        <!-- أزرار -->
                        <div class="flex justify-end gap-4 pt-4 border-t">
                            <a href="{{ route('messages.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                                {{ __('إلغاء') }}
                            </a>
                            <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transition duration-300">
                                {{ __('إرسال الرسالة') }}
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
