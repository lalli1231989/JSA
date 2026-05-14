<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('تعديل التذكير') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-8">

                    <form method="POST" action="{{ route('reminders.update', $reminder) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- البوليصة -->
                        <div>
                            <label for="policy_id" class="block text-sm font-medium text-gray-700">{{ __('البوليصة') }} *</label>
                            <select name="policy_id" id="policy_id" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
                                @foreach(\App\Models\Policy::all() as $policy)
                                    <option value="{{ $policy->id }}" {{ $reminder->policy_id == $policy->id ? 'selected' : '' }}>
                                        {{ $policy->policy_number }} - {{ $policy->client->full_name ?? '-' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- نوع التذكير -->
                        <div>
                            <label for="reminder_type" class="block text-sm font-medium text-gray-700">{{ __('نوع التذكير') }} *</label>
                            <select name="reminder_type" id="reminder_type" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
                                <option value="renewal" {{ $reminder->reminder_type == 'renewal' ? 'selected' : '' }}>{{ __('تجديد') }}</option>
                                <option value="payment" {{ $reminder->reminder_type == 'payment' ? 'selected' : '' }}>{{ __('دفع') }}</option>
                            </select>
                        </div>

                        <!-- تاريخ التذكير -->
                        <div>
                            <label for="reminder_date" class="block text-sm font-medium text-gray-700">{{ __('تاريخ التذكير') }} *</label>
                            <input type="date" name="reminder_date" id="reminder_date" required value="{{ $reminder->reminder_date->format('Y-m-d') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
                        </div>

                        <!-- الرسالة -->
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700">{{ __('نص الرسالة') }}</label>
                            <textarea name="message" id="message" rows="3"
                                      class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">{{ $reminder->message }}</textarea>
                        </div>

                        <!-- الحالة -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('حالة الإشعار') }}</label>
                            <div class="mt-2">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="is_notified" value="1" {{ $reminder->is_notified ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-red-600 shadow-sm focus:border-red-500 focus:ring-red-500">
                                    <span class="mr-2 text-sm text-gray-700">{{ __('تم الإشعار') }}</span>
                                </label>
                            </div>
                        </div>

                        <!-- طريقة الإشعار -->
                        <div>
                            <label for="notified_by" class="block text-sm font-medium text-gray-700">{{ __('طريقة الإشعار') }}</label>
                            <select name="notified_by" id="notified_by"
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
                                <option value="">{{ __('اختر') }}</option>
                                <option value="phone" {{ $reminder->notified_by == 'phone' ? 'selected' : '' }}>{{ __('اتصال هاتفي') }}</option>
                                <option value="sms" {{ $reminder->notified_by == 'sms' ? 'selected' : '' }}>{{ __('رسالة SMS') }}</option>
                            </select>
                        </div>

                        <!-- أزرار -->
                        <div class="flex justify-end gap-4 pt-4 border-t">
                            <a href="{{ route('reminders.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                                {{ __('إلغاء') }}
                            </a>
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transition duration-300">
                                {{ __('تحديث') }}
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
