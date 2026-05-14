<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="bg-green-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">✏️ تعديل بيانات الموظف</h2>
                </div>

                <form action="{{ route('employees.update', $employee) }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">الاسم الكامل *</label>
                        <input type="text" name="full_name" required value="{{ old('full_name', $employee->full_name) }}"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">البريد الإلكتروني *</label>
                        <input type="email" name="email" required value="{{ old('email', $employee->email) }}"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">رقم الهاتف</label>
                        <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">كلمة المرور (اتركه فارغاً إذا لا تريد التغيير)</label>
                        <input type="password" name="password"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">تأكيد كلمة المرور</label>
                        <input type="password" name="password_confirmation"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ $employee->is_active ? 'checked' : '' }}
                               class="h-4 w-4 text-green-600 border-gray-300 rounded">
                        <label class="mr-2 block text-sm text-gray-700">حساب نشط</label>
                    </div>

                    <div class="flex justify-end gap-4 pt-4 border-t">
                        <a href="{{ route('employees.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg">إلغاء</a>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-8 rounded-lg shadow-lg">💾 تحديث</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
