<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('تعديل الدفعة') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-8">

                    <form method="POST" action="{{ route('payments.update', $payment) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- البوليصة -->
                        <div>
                            <label for="policy_id" class="block text-sm font-medium text-gray-700">{{ __('البوليصة') }} *</label>
                            <select name="policy_id" id="policy_id" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                @foreach(\App\Models\Policy::all() as $policy)
                                    <option value="{{ $policy->id }}" {{ $payment->policy_id == $policy->id ? 'selected' : '' }}>
                                        {{ $policy->policy_number }} - {{ $policy->client->full_name ?? '-' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- المبلغ -->
                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700">{{ __('مبلغ الدفعة') }} *</label>
                            <input type="number" name="amount" id="amount" step="0.01" min="0" required value="{{ $payment->amount }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-purple-500 focus:ring-purple-500">
                        </div>

                        <!-- تاريخ الدفع -->
                        <div>
                            <label for="payment_date" class="block text-sm font-medium text-gray-700">{{ __('تاريخ الدفع') }} *</label>
                            <input type="date" name="payment_date" id="payment_date" required value="{{ $payment->payment_date->format('Y-m-d') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-purple-500 focus:ring-purple-500">
                        </div>

                        <!-- طريقة الدفع -->
                        <div>
                            <label for="payment_method" class="block text-sm font-medium text-gray-700">{{ __('طريقة الدفع') }} *</label>
                            <select name="payment_method" id="payment_method" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                <option value="cash" {{ $payment->payment_method == 'cash' ? 'selected' : '' }}>{{ __('نقدي') }}</option>
                                <option value="bank_transfer" {{ $payment->payment_method == 'bank_transfer' ? 'selected' : '' }}>{{ __('تحويل بنكي') }}</option>
                                <option value="check" {{ $payment->payment_method == 'check' ? 'selected' : '' }}>{{ __('شيك') }}</option>
                                <option value="other" {{ $payment->payment_method == 'other' ? 'selected' : '' }}>{{ __('أخرى') }}</option>
                            </select>
                        </div>

                        <!-- رقم المرجع -->
                        <div>
                            <label for="reference_number" class="block text-sm font-medium text-gray-700">{{ __('رقم المرجع') }}</label>
                            <input type="text" name="reference_number" id="reference_number" value="{{ $payment->reference_number }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-purple-500 focus:ring-purple-500">
                        </div>

                        <!-- ملاحظات -->
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700">{{ __('ملاحظات') }}</label>
                            <textarea name="notes" id="notes" rows="2"
                                      class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-purple-500 focus:ring-purple-500">{{ $payment->notes }}</textarea>
                        </div>

                        <!-- أزرار -->
                        <div class="flex justify-end gap-4 pt-4 border-t">
                            <a href="{{ route('payments.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                                {{ __('إلغاء') }}
                            </a>
                            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transition duration-300">
                                {{ __('تحديث') }}
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
