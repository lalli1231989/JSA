<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">🚨 أنواع المطالبات</h2>
                <a href="{{ route('claim-types.create') }}" class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-6 rounded-lg shadow">
                    ➕ نوع جديد
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">#</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">النوع</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">الوصف</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">الحالة</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-gray-500">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($types as $type)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 text-sm font-medium">{{ $type->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $type->description ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if($type->is_active)
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">نشط</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">معطل</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center text-sm">
                                <a href="{{ route('claim-types.edit', $type) }}" class="text-blue-600 mx-1">✏️</a>
                                <form action="{{ route('claim-types.destroy', $type) }}" method="POST" class="inline" onsubmit="return confirm('هل أنت متأكد؟')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 mx-1">🗑️</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">لا توجد أنواع مسجلة</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $types->links() }}</div>

        </div>
    </div>
</x-app-layout>
