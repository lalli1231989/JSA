<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="bg-blue-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">✏️ تعديل نوع المطالبة</h2>
                </div>

                <form action="{{ route('claim-types.update', $claimType) }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">اسم النوع *</label>
                        <input type="text" name="name" required
                               value="{{ old('name', $claimType->name) }}"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">الوصف</label>
                        <textarea name="description" rows="2"
                                  class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $claimType->description) }}</textarea>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" value="1"
                               {{ old('is_active', $claimType->is_active) ? 'checked' : '' }}
                               class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                        <label class="mr-2 block text-sm text-gray-700">نشط</label>
                    </div>

                    <div class="flex justify-end gap-4 pt-4 border-t">
                        <a href="{{ route('claim-types.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg">إلغاء</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-8 rounded-lg shadow-lg">💾 تحديث</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
