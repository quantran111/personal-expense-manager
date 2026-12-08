<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index()
    {
        $budgets = Budget::where('user_id', Auth::id())
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        foreach ($budgets as $budget) {
            $totalExpenses = Expense::whereYear('date', $budget->year)
                ->whereMonth('date', $budget->month)
                ->where('user_id', Auth::id())
                ->sum('amount');

            $budget->spent = $totalExpenses;
            $budget->remaining = $budget->amount - $totalExpenses;
            $budget->percentage = $budget->amount > 0 ? ($totalExpenses / $budget->amount) * 100 : 0;
        }

        return view('budgets.index', compact('budgets'));
    }

    public function create()
    {
        return view('budgets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2020|max:2030'
        ]);

        $existingBudget = Budget::where('month', $request->month)
            ->where('year', $request->year)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingBudget) {
            return redirect()->back()
                ->with('error', 'Đã tồn tại ngân sách cho tháng ' . $request->month . '/' . $request->year . '!');
        }

        Budget::create([
            'amount' => $request->amount,
            'month' => $request->month,
            'year' => $request->year,
            'user_id' => Auth::id()
        ]);

        return redirect()->route('budgets.index')
            ->with('success', 'Thêm ngân sách thành công!');
    }

    public function edit(Budget $budget)
    {
        if ($budget->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền chỉnh sửa ngân sách này.');
        }

        return view('budgets.edit', compact('budget'));
    }

    public function update(Request $request, Budget $budget)
    {
        if ($budget->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền cập nhật ngân sách này.');
        }

        $request->validate([
            'amount' => 'required|numeric|min:0'
        ]);

        $budget->update(['amount' => $request->amount]);

        return redirect()->route('budgets.index')
            ->with('success', 'Cập nhật ngân sách thành công!');
    }

    public function destroy(Budget $budget)
    {
        if ($budget->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xóa ngân sách này.');
        }

        $budget->delete();

        return redirect()->route('budgets.index')
            ->with('success', 'Xóa ngân sách thành công!');
    }

    public function checkBudgetAlert()
    {
        $currentMonth = date('m');
        $currentYear = date('Y');

        $budget = Budget::where('month', $currentMonth)
            ->where('year', $currentYear)
            ->where('user_id', Auth::id())
            ->first();

        if (!$budget) {
            return response()->json(['alert' => false]);
        }

        $totalExpenses = Expense::whereYear('date', $currentYear)
            ->whereMonth('date', $currentMonth)
            ->where('user_id', Auth::id())
            ->sum('amount');

        $alert = $totalExpenses >= $budget->amount;

        return response()->json([
            'alert' => $alert,
            'budget' => $budget->amount,
            'spent' => $totalExpenses,
            'percentage' => $budget->amount > 0 ? ($totalExpenses / $budget->amount) * 100 : 0
        ]);
    }
}
