<?php

namespace App\Http\Controllers;

use App\Models\CashBox;
use App\Models\Expense;
use App\Models\User;
use App\Services\FinancialLedgerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    public function __construct(private readonly FinancialLedgerService $ledger)
    {
    }

    public function index(Request $request)
    {
        $query = Expense::with(['creator', 'cashBox'])->latest();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('expense_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('expense_date', '<=', $request->to_date);
        }

        $expenses = $query->paginate(20);
        $totalExpenses = (clone $query)->sum('amount');

        $categoryTotals = Expense::selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        return view('expenses.index', compact('expenses', 'totalExpenses', 'categoryTotals'));
    }

    public function create()
    {
        $employees = User::whereIn('role', ['employee', 'accountant'])->get();
        $cashBoxes = CashBox::where('is_active', true)->get();

        return view('expenses.create', compact('employees', 'cashBoxes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:salary,rent,utilities,marketing,maintenance,other',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'cash_box_id' => 'required|exists:cash_boxes,id',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $validated['created_by'] = Auth::id();

        DB::transaction(function () use ($validated) {
            $expense = Expense::create($validated);

            $this->ledger->recordCashBoxMovement(
                cashBoxId: (int) $validated['cash_box_id'],
                date: $validated['expense_date'],
                referenceType: 'expense',
                referenceId: (int) $expense->id,
                description: 'مصروف: ' . $expense->title,
                debit: 0,
                credit: (float) $validated['amount'],
                userId: (int) Auth::id(),
                preventNegative: true
            );
        });

        return redirect()->route('expenses.index')->with('success', 'تم تسجيل المصروف بنجاح!');
    }

    public function edit(Expense $expense)
    {
        $employees = User::whereIn('role', ['employee', 'accountant'])->get();
        $cashBoxes = CashBox::where('is_active', true)->get();

        return view('expenses.edit', compact('expense', 'employees', 'cashBoxes'));
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:salary,rent,utilities,marketing,maintenance,other',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'cash_box_id' => 'required|exists:cash_boxes,id',
            'user_id' => 'nullable|exists:users,id',
        ]);

        DB::transaction(function () use ($expense, $validated) {
            $oldCashBoxId = $expense->cash_box_id;
            $oldAmount = (float) $expense->amount;
            $oldDate = optional($expense->expense_date)->toDateString();
            $financialChanged = $oldCashBoxId != $validated['cash_box_id']
                || $oldAmount != (float) $validated['amount']
                || $oldDate !== $validated['expense_date'];

            if ($financialChanged && $oldCashBoxId) {
                if (CashBox::query()->whereKey($oldCashBoxId)->exists()) {
                    $this->ledger->recordCashBoxMovement(
                        cashBoxId: (int) $oldCashBoxId,
                        date: now()->toDateString(),
                        referenceType: 'expense_adjustment_reversal',
                        referenceId: (int) $expense->id,
                        description: 'عكس قيد تعديل مصروف: ' . $expense->title,
                        debit: $oldAmount,
                        credit: 0,
                        userId: (int) Auth::id(),
                        preventNegative: false
                    );
                }
            }

            $expense->update($validated);

            if ($financialChanged) {
                $this->ledger->recordCashBoxMovement(
                    cashBoxId: (int) $validated['cash_box_id'],
                    date: $validated['expense_date'],
                    referenceType: 'expense_adjustment',
                    referenceId: (int) $expense->id,
                    description: 'تعديل مصروف: ' . $expense->title,
                    debit: 0,
                    credit: (float) $validated['amount'],
                    userId: (int) Auth::id(),
                    preventNegative: true
                );
            }
        });

        return redirect()->route('expenses.index')->with('success', 'تم تحديث المصروف!');
    }

    public function destroy(Expense $expense)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->back()->with('error', 'ليس لديك صلاحية الحذف! فقط المدير يمكنه الحذف.');
        }

        DB::transaction(function () use ($expense) {
            $cashBox = $expense->cashBox;

            if ($cashBox) {
                $this->ledger->recordCashBoxMovement(
                    cashBoxId: (int) $cashBox->id,
                    date: now()->toDateString(),
                    referenceType: 'expense_reversal',
                    referenceId: (int) $expense->id,
                    description: 'حذف مصروف: ' . $expense->title,
                    debit: (float) $expense->amount,
                    credit: 0,
                    userId: (int) Auth::id(),
                    preventNegative: false
                );
            }

            $expense->delete();
        });

        return redirect()->route('expenses.index')->with('success', 'تم حذف المصروف!');
    }
}
