<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('إضافة تذكير جديد') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-8">

                    <form method="POST" action="{{ route('reminders.store') }}" class="space-y-6">
                        @csrf

                        <!-- البوليصة -->
                        <div>
                            <label for="policy_id" class="block text-sm font-medium text-gray-700">{{ __('البوليصة') }} *</label>
                            <select name="policy_id" id="policy_id" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
                                <option value="">{{ __('اختر بوليصة') }}</option>
                                @foreach(\App\Models\Policy::where('status', 'active')->get() as $policy)
                                    <option value="{{ $policy->id }}">
                                        {{ $policy->policy_number }} - {{ $policy->client->full_name ?? '-' }} ({{ $policy->end_date }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- نوع التذكير -->
                        <div>
                            <label for="reminder_type" class="block text-sm font-medium text-gray-700">{{ __('نوع التذكير') }} *</label>
                            <select name="reminder_type" id="reminder_type" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
                                <option value="renewal">{{ __('تجديد') }}</option>
                                <option value="payment">{{ __('دفع') }}</option>
                            </select>
                        </div>

                        <!-- تاريخ التذكير -->
                        <div>
                            <label for="reminder_date" class="block text-sm font-medium text-gray-700">{{ __('تاريخ التذكير') }} *</label>
                            <input type="date" name="reminder_date" id="reminder_date" required
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
                        </div>

                        <!-- الرسالة -->
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700">{{ __('نص الرسالة') }}</label>
                            <textarea name="message" id="message" rows="3"
                                      class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500"
                                      placeholder="نص التذكير..."></textarea>
                        </div>

                        <!-- أزرار -->
                        <div class="flex justify-end gap-4 pt-4 border-t">
                            <a href="{{ route('reminders.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                                {{ __('إلغاء') }}
                            </a>
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transition duration-300">
                                {{ __('حفظ التذكير') }}
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
