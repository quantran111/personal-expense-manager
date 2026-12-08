<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Category;
use App\Models\Budget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('category')
            ->where('user_id', Auth::id())
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $categories = Category::all();
        $totalExpenses = Expense::where('user_id', Auth::id())->sum('amount');

        $currentBudget = Budget::where('month', date('m'))
            ->where('year', date('Y'))
            ->where('user_id', Auth::id())
            ->first();

        return view('expenses.index', compact(
            'expenses',
            'categories',
            'totalExpenses',
            'currentBudget'
        ));
    }

    public function create()
    {
        $categories = Category::all();
        return view('expenses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'category_id' => 'required|exists:categories,id'
        ]);

        Expense::create([
            'description' => $request->description,
            'amount' => $request->amount,
            'date' => $request->date,
            'category_id' => $request->category_id,
            'note' => $request->note,
            'user_id' => Auth::id()
        ]);

        return redirect()->route('expenses.index')
            ->with('success', 'Thêm khoản chi thành công!');
    }

    public function show(Expense $expense)
    {
        if ($expense->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền truy cập khoản chi này.');
        }

        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        if ($expense->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền chỉnh sửa khoản chi này.');
        }

        $categories = Category::all();
        return view('expenses.edit', compact('expense', 'categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        if ($expense->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền cập nhật khoản chi này.');
        }

        $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'category_id' => 'required|exists:categories,id'
        ]);

        $expense->update([
            'description' => $request->description,
            'amount' => $request->amount,
            'date' => $request->date,
            'category_id' => $request->category_id,
            'note' => $request->note
        ]);

        return redirect()->route('expenses.index')
            ->with('success', 'Cập nhật khoản chi thành công!');
    }

    public function destroy(Expense $expense)
    {
        if ($expense->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xóa khoản chi này.');
        }

        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Xóa khoản chi thành công!');
    }

    public function search(Request $request)
    {
        $query = Expense::with('category')
            ->where('user_id', Auth::id());

        if ($request->keyword) {
            $query->where('description', 'like', '%' . $request->keyword . '%');
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->start_date) {
            $query->where('date', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->where('date', '<=', $request->end_date);
        }

        $expenses = $query->orderBy('date', 'desc')->get();
        $categories = Category::all();
        $totalExpenses = $expenses->sum('amount');

        $currentBudget = Budget::where('month', date('m'))
            ->where('year', date('Y'))
            ->where('user_id', Auth::id())
            ->first();

        return view('expenses.index', compact(
            'expenses',
            'categories',
            'totalExpenses',
            'currentBudget'
        ));
    }

    public function statistics()
    {
        $categoryStats = DB::table('expenses')
            ->join('categories', 'expenses.category_id', '=', 'categories.id')
            ->where('expenses.user_id', Auth::id())
            ->select('categories.name', 'categories.color', DB::raw('SUM(expenses.amount) as total'))
            ->groupBy('categories.id', 'categories.name', 'categories.color')
            ->get();

        $monthlyStats = DB::table('expenses')
            ->where('user_id', Auth::id())
            ->select(
                DB::raw('YEAR(date) as year'),
                DB::raw('MONTH(date) as month'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        return view('expenses.statistics', compact('categoryStats', 'monthlyStats'));
    }
}
