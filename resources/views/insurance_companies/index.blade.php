<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">🏢 شركات التأمين</h2>
                <a href="{{ route('insurance-companies.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow">
                    ➕ شركة جديدة
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">#</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">الاسم</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">الهاتف</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">البريد</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">الحالة</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-gray-500">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($companies as $company)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 text-sm font-medium">{{ $company->name }}</td>
                            <td class="px-4 py-3 text-sm">{{ $company->phone ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $company->email ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if($company->is_active)
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">نشط</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">معطل</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center text-sm">
                                <a href="{{ route('insurance-companies.edit', $company) }}" class="text-blue-600 mx-1">✏️</a>
                                <form action="{{ route('insurance-companies.destroy', $company) }}" method="POST" class="inline" onsubmit="return confirm('هل أنت متأكد؟')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 mx-1">🗑️</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">لا توجد شركات تأمين مسجلة</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $companies->links() }}</div>
        </div>
    </div>
</x-app-layout>
