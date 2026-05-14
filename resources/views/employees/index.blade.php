<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">إدارة الموظفين</h2>
                    <p class="text-sm text-gray-500 mt-1">إدارة الحسابات، الصلاحيات، واستعادة كلمة السر</p>
                </div>
                <a href="{{ route('employees.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow">
                    موظف جديد
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-right text-xs font-bold text-gray-500">#</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-gray-500">الاسم</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-gray-500">البريد</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-gray-500">الهاتف</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-gray-500">الحالة</th>
                                <th class="px-6 py-3 text-center text-xs font-bold text-gray-500">الصلاحيات</th>
                                <th class="px-6 py-3 text-center text-xs font-bold text-gray-500">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($employees as $employee)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $employee->full_name ?? $employee->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $employee->email }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $employee->phone ?? '-' }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        @if($employee->is_active)
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">نشط</span>
                                        @else
                                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">معطل</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('user-permissions.edit', $employee) }}" class="text-blue-600 hover:text-blue-800 text-sm font-bold">
                                            تخصيص
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 text-center text-sm">
                                        <div class="inline-flex items-center justify-center gap-3">
                                            <a href="{{ route('employees.edit', $employee) }}" class="text-green-600 hover:text-green-800" title="تعديل">
                                                تعديل
                                            </a>

                                            <form action="{{ route('employees.send-password-reset', $employee) }}" method="POST" class="inline" onsubmit="return confirm('هل تريد إرسال رابط إعادة تعيين كلمة السر لهذا الموظف؟')">
                                                @csrf
                                                <button type="submit" class="text-blue-600 hover:text-blue-800 font-bold" title="إرسال رابط كلمة السر">
                                                    رابط كلمة السر
                                                </button>
                                            </form>

                                            <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="inline" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800" title="حذف">
                                                    حذف
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                        لا يوجد موظفون مسجلون
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
