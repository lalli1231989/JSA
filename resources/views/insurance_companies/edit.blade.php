<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="bg-indigo-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">✏️ تعديل شركة التأمين</h2>
                </div>

                <form action="{{ route('insurance-companies.update', $insuranceCompany) }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">اسم الشركة *</label>
                        <input type="text" name="name" required value="{{ old('name', $insuranceCompany->name) }}"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">الاسم بالفرنسية</label>
                        <input type="text" name="name_fr" value="{{ old('name_fr', $insuranceCompany->name_fr) }}"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">الهاتف</label>
                            <input type="text" name="phone" value="{{ old('phone', $insuranceCompany->phone) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">البريد الإلكتروني</label>
                            <input type="email" name="email" value="{{ old('email', $insuranceCompany->email) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">العنوان</label>
                        <textarea name="address" rows="2"
                                  class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('address', $insuranceCompany->address) }}</textarea>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $insuranceCompany->is_active) ? 'checked' : '' }}
                               class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                        <label class="mr-2 block text-sm text-gray-700">نشطة</label>
                    </div>

                    <div class="flex justify-end gap-4 pt-4 border-t">
                        <a href="{{ route('insurance-companies.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg">
                            إلغاء
                        </a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-8 rounded-lg shadow-lg">
                            💾 تحديث
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
