<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('تعديل بيانات العميل') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-8">

                    <form method="POST" action="{{ route('clients.update', $client) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- الاسم الكامل -->
                        <div>
                            <label for="full_name" class="block text-sm font-medium text-gray-700">{{ __('الاسم الكامل') }} *</label>
                            <input type="text" name="full_name" id="full_name" required value="{{ $client->full_name }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- الهاتف -->
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">{{ __('رقم الهاتف') }} *</label>
                            <input type="text" name="phone" id="phone" required value="{{ $client->phone }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- الهاتف 2 -->
                        <div>
                            <label for="phone2" class="block text-sm font-medium text-gray-700">{{ __('رقم هاتف ثانوي') }}</label>
                            <input type="text" name="phone2" id="phone2" value="{{ $client->phone2 }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- رقم البطاقة -->
                        <div>
                            <label for="id_card_number" class="block text-sm font-medium text-gray-700">{{ __('رقم بطاقة التعريف') }}</label>
                            <input type="text" name="id_card_number" id="id_card_number" value="{{ $client->id_card_number }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- ملاحظات -->
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700">{{ __('ملاحظات') }}</label>
                            <textarea name="notes" id="notes" rows="3"
                                      class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ $client->notes }}</textarea>
                        </div>

                        <!-- أزرار -->
                        <div class="flex justify-end gap-4 pt-4 border-t">
                            <a href="{{ route('clients.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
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
