<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">{{ __('Dépenses') }}</h2>
                <a href="{{ route('expenses.create') }}"
                   class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg shadow">
                    {{ __('Nouvelle dépense') }}
                </a>
            </div>

            @php
                $labels = ['salary'=>__('Salaires'),'rent'=>__('Loyer'),'utilities'=>__('Services'),'marketing'=>__('Marketing'),'maintenance'=>__('Maintenance'),'other'=>__('Autre')];
                $colors = ['salary'=>'bg-blue-100 text-blue-800','rent'=>'bg-purple-100 text-purple-800','utilities'=>'bg-yellow-100 text-yellow-800','marketing'=>'bg-pink-100 text-pink-800','maintenance'=>'bg-orange-100 text-orange-800','other'=>'bg-gray-100 text-gray-800'];
            @endphp

            <!-- إجماليات الفئات -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
                @foreach(['salary', 'rent', 'utilities', 'marketing', 'maintenance', 'other'] as $cat)
                    <div class="{{ $colors[$cat] }} border rounded-lg p-4 text-center">
                        <div class="text-xs font-bold">{{ $labels[$cat] }}</div>
                        <div class="text-lg font-bold mt-1">{{ number_format($categoryTotals[$cat] ?? 0, 2) }} {{ __('DH') }}</div>
                    </div>
                @endforeach
            </div>

            <!-- إجمالي الكل -->
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6 flex justify-between items-center">
                <span class="text-red-800 font-bold text-lg">{{ __('Total des dépenses') }}</span>
                <span class="text-red-900 font-bold text-2xl">{{ number_format($totalExpenses, 2) }} {{ __('DH') }}</span>
            </div>

            <!-- فلترة -->
            <form method="GET" class="bg-white rounded-lg shadow p-4 mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Catégorie') }}</label>
                    <select name="category" class="mt-1 block w-full border-gray-300 rounded-md">
                        <option value="">{{ __('Tous') }}</option>
                        <option value="salary" {{ request('category')=='salary'?'selected':'' }}>{{ __('Salaires') }}</option>
                        <option value="rent" {{ request('category')=='rent'?'selected':'' }}>{{ __('Loyer') }}</option>
                        <option value="utilities" {{ request('category')=='utilities'?'selected':'' }}>{{ __('Services') }}</option>
                        <option value="marketing" {{ request('category')=='marketing'?'selected':'' }}>{{ __('Marketing') }}</option>
                        <option value="maintenance" {{ request('category')=='maintenance'?'selected':'' }}>{{ __('Maintenance') }}</option>
                        <option value="other" {{ request('category')=='other'?'selected':'' }}>{{ __('Autre') }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Du') }}</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="mt-1 block w-full border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Au') }}</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="mt-1 block w-full border-gray-300 rounded-md">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded-md">{{ __('Filtrer') }}</button>
                    <a href="{{ route('expenses.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md">{{ __('Réinitialiser') }}</a>
                </div>
            </form>

            <!-- جدول المصاريف -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Date') }}</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Titre') }}</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Catégorie') }}</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">{{ __('Montant') }}</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-gray-500">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($expenses as $expense)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm">{{ $expense->expense_date->format('Y-m-d') }}</td>
                            <td class="px-4 py-3 text-sm font-medium">{{ $expense->title }}</td>
                            <td class="px-4 py-3 text-sm">
                                <span class="px-2 py-1 rounded-full text-xs font-bold {{ $colors[$expense->category] ?? 'bg-gray-100' }}">
                                    {{ $labels[$expense->category] ?? $expense->category }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm font-bold text-red-600">{{ number_format($expense->amount, 2) }} {{ __('DH') }}</td>
                            <td class="px-4 py-3 text-center text-sm">
                                <a href="{{ route('expenses.edit', $expense) }}" class="text-blue-600 mx-1">{{ __('Modifier') }}</a>
                                <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Confirmer la suppression ?') }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 mx-1">{{ __('Supprimer') }}</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">{{ __('Aucune dépense enregistrée') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $expenses->links() }}</div>
        </div>
    </div>
</x-app-layout>
