<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('تعديل شركة التأمين') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-8">

                    <form method="POST" action="{{ route('companies.update', $company) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- الاسم -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">{{ __('اسم الشركة') }} *</label>
                            <input type="text" name="name" id="name" required value="{{ $company->name }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- الهاتف -->
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">{{ __('رقم الهاتف') }}</label>
                            <input type="text" name="phone" id="phone" value="{{ $company->phone }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- أزرار -->
                        <div class="flex justify-end gap-4 pt-4 border-t">
                            <a href="{{ route('companies.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                                {{ __('إلغاء') }}
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transition duration-300">
                                {{ __('تحديث') }}
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
