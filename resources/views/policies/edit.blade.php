<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('تعديل البوليصة') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-8">

                    <form method="POST" action="{{ route('policies.update', $policy) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- رقم البوليصة -->
                        <div>
                            <label for="policy_number" class="block text-sm font-medium text-gray-700">{{ __('رقم البوليصة') }} *</label>
                            <input type="text" name="policy_number" id="policy_number" required value="{{ $policy->policy_number }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500">
                        </div>

                        <div>
                            <label for="certificate_number" class="block text-sm font-medium text-gray-700">{{ __('رقم الشهادة') }} <span id="editCertificateRequiredMark">*</span></label>
                            <input type="text" name="certificate_number" id="certificate_number" required value="{{ old('certificate_number', $policy->certificate_number) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500">
                            <p class="mt-1 text-xs text-gray-500">{{ __('بعد استهلاك الشهادة لا يمكن تغيير رقمها.') }}</p>
                        </div>

                        <!-- العميل -->
                        <div>
                            <label for="client_id" class="block text-sm font-medium text-gray-700">{{ __('العميل') }} *</label>
                            <select name="client_id" id="client_id" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500">
                                @foreach(\App\Models\Client::all() as $client)
                                    <option value="{{ $client->id }}" {{ $policy->client_id == $client->id ? 'selected' : '' }}>
                                        {{ $client->full_name }} - {{ $client->phone }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- نوع التأمين -->
                        <div>
                            <label for="insurance_type_id" class="block text-sm font-medium text-gray-700">{{ __('نوع التأمين') }} *</label>
                            <select name="insurance_type_id" id="insurance_type_id" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500">
                                @foreach(\App\Models\InsuranceType::all() as $type)
                                    <option value="{{ $type->id }}" data-is-vehicle="{{ $type->is_vehicle_insurance ? '1' : '0' }}" {{ $policy->insurance_type_id == $type->id ? 'selected' : '' }}>
                                        {{ $type->localized_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- شركة التأمين -->
                        <div>
                            <label for="insurance_company_id" class="block text-sm font-medium text-gray-700">{{ __('شركة التأمين') }} *</label>
                            <select name="insurance_company_id" id="insurance_company_id" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500">
                                @foreach(\App\Models\InsuranceCompany::all() as $company)
                                    <option value="{{ $company->id }}" {{ $policy->insurance_company_id == $company->id ? 'selected' : '' }}>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- لوحة الترقيم -->
                        <div>
                            <label for="vehicle_plate" class="block text-sm font-medium text-gray-700">{{ __('لوحة الترقيم') }} <span id="editVehicleRequiredMark">*</span></label>
                            <input type="text" name="vehicle_plate" id="vehicle_plate" value="{{ $policy->vehicle_plate }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500">
                        </div>

                        <!-- السعر -->
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700">{{ __('ثمن التأمين') }} *</label>
                            <input type="number" name="price" id="price" step="0.01" min="0" required value="{{ $policy->price }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500">
                        </div>

                        <!-- نوع الدفع -->
                        <div>
                            <label for="payment_type" class="block text-sm font-medium text-gray-700">{{ __('نوع الدفع') }} *</label>
                            <select name="payment_type" id="payment_type" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500">
                                <option value="full" {{ $policy->payment_type == 'full' ? 'selected' : '' }}>{{ __('كامل') }}</option>
                                <option value="installment_4x" {{ $policy->payment_type == 'installment_4x' ? 'selected' : '' }}>{{ __('4 دفعات') }}</option>
                                <option value="installment_3x" {{ $policy->payment_type == 'installment_3x' ? 'selected' : '' }}>{{ __('3 دفعات') }}</option>
                                <option value="installment_2x" {{ $policy->payment_type == 'installment_2x' ? 'selected' : '' }}>{{ __('دفعتين') }}</option>
                            </select>
                        </div>

                        <!-- حالة الدفع -->
                        <div>
                            <label for="payment_status" class="block text-sm font-medium text-gray-700">{{ __('حالة الدفع') }} *</label>
                            <select name="payment_status" id="payment_status" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500">
                                <option value="paid" {{ $policy->payment_status == 'paid' ? 'selected' : '' }}>{{ __('مدفوع') }}</option>
                                <option value="partial" {{ $policy->payment_status == 'partial' ? 'selected' : '' }}>{{ __('جزئي') }}</option>
                                <option value="debt" {{ $policy->payment_status == 'debt' ? 'selected' : '' }}>{{ __('دين') }}</option>
                            </select>
                        </div>

                        <!-- المبلغ المدفوع -->
                        <div>
                            <label for="amount_paid" class="block text-sm font-medium text-gray-700">{{ __('المبلغ المدفوع') }}</label>
                            <input type="number" name="amount_paid" id="amount_paid" step="0.01" min="0" value="{{ $policy->amount_paid }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500">
                        </div>

                        <!-- الحالة -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">{{ __('حالة البوليصة') }} *</label>
                            <select name="status" id="status" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500">
                                <option value="active" {{ $policy->status == 'active' ? 'selected' : '' }}>{{ __('نشطة') }}</option>
                                <option value="expired" {{ $policy->status == 'expired' ? 'selected' : '' }}>{{ __('منتهية') }}</option>
                                <option value="renewed" {{ $policy->status == 'renewed' ? 'selected' : '' }}>{{ __('مجددة') }}</option>
                                <option value="cancelled" {{ $policy->status == 'cancelled' ? 'selected' : '' }}>{{ __('ملغاة') }}</option>
                                <option value="vehicle_changed" {{ $policy->status == 'vehicle_changed' ? 'selected' : '' }}>{{ __('تغيير عربة') }}</option>
                                <option value="plate_changed" {{ $policy->status == 'plate_changed' ? 'selected' : '' }}>{{ __('تغيير لوحة') }}</option>
                            </select>
                        </div>

                        <!-- تاريخ البداية -->
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700">{{ __('تاريخ البداية') }} *</label>
                            <input type="date" name="start_date" id="start_date" required value="{{ $policy->start_date->format('Y-m-d') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500">
                        </div>

                        <!-- تاريخ الانتهاء -->
                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-700">{{ __('تاريخ الانتهاء') }} *</label>
                            <input type="date" name="end_date" id="end_date" required value="{{ $policy->end_date->format('Y-m-d') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500">
                        </div>

                        <!-- ملاحظات -->
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700">{{ __('ملاحظات') }}</label>
                            <textarea name="notes" id="notes" rows="3"
                                      class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500">{{ $policy->notes }}</textarea>
                        </div>

                        <!-- أزرار -->
                        <div class="flex justify-end gap-4 pt-4 border-t">
                            <a href="{{ route('policies.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                                {{ __('إلغاء') }}
                            </a>
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transition duration-300">
                                {{ __('تحديث') }}
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

    <script>
        function updateEditVehicleRequiredFields() {
            const select = document.getElementById('insurance_type_id');
            const selected = select.options[select.selectedIndex];
            const isVehicle = (selected?.getAttribute('data-is-vehicle') || '1') === '1';

            const vehicleInput = document.getElementById('vehicle_plate');
            const certificateInput = document.getElementById('certificate_number');
            const vehicleMark = document.getElementById('editVehicleRequiredMark');
            const certificateMark = document.getElementById('editCertificateRequiredMark');

            vehicleInput.required = isVehicle;
            certificateInput.required = isVehicle;
            vehicleMark.style.display = isVehicle ? 'inline' : 'none';
            certificateMark.style.display = isVehicle ? 'inline' : 'none';
        }

        document.getElementById('insurance_type_id').addEventListener('change', updateEditVehicleRequiredFields);
        updateEditVehicleRequiredFields();
    </script>
</x-app-layout>
