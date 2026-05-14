<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="bg-orange-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">تعديل مصروف</h2>
                </div>

                <form action="{{ route('expenses.update', $expense) }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">عنوان المصروف *</label>
                            <input type="text" name="title" value="{{ old('title', $expense->title) }}" required
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">الفئة *</label>
                            <select name="category" required class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500">
                                @php
                                    $cats = ['salary' => 'رواتب', 'rent' => 'كراء', 'utilities' => 'خدمات', 'marketing' => 'تسويق', 'maintenance' => 'صيانة', 'other' => 'أخرى'];
                                @endphp
                                @foreach($cats as $val => $label)
                                    <option value="{{ $val }}" {{ old('category', $expense->category) == $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">المبلغ (د.م) *</label>
                            <input type="number" name="amount" step="0.01" min="0.01" value="{{ old('amount', $expense->amount) }}" required
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">تاريخ المصروف *</label>
                            <input type="date" name="expense_date" value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}" required
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">الصندوق *</label>
                            <select name="cash_box_id" required class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500">
                                <option value="">اختر الصندوق</option>
                                @foreach($cashBoxes as $cashBox)
                                    <option value="{{ $cashBox->id }}" {{ old('cash_box_id', $expense->cash_box_id) == $cashBox->id ? 'selected' : '' }}>
                                        {{ $cashBox->name }} - {{ number_format($cashBox->current_balance, 2) }} د.م
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">الموظف المستفيد</label>
                            <select name="user_id" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500">
                                <option value="">بدون موظف</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ old('user_id', $expense->user_id) == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->full_name ?? $emp->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">ملاحظات</label>
                            <textarea name="description" rows="3"
                                      class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500">{{ old('description', $expense->description) }}</textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-4 pt-4 border-t">
                        <a href="{{ route('expenses.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg">
                            إلغاء
                        </a>
                        <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-8 rounded-lg shadow-lg">
                            تحديث المصروف
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
