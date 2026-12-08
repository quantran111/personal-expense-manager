@extends('layouts.app')

@section('title', 'Quản lý Chi tiêu')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Danh sách Chi tiêu</h5>
                <a href="{{ route('expenses.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i>Thêm mới
                </a>
            </div>
            <div class="card-body">
                <!-- Form tìm kiếm -->


                <!-- Bảng chi tiêu -->
                @if($expenses->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Mô tả</th>
                                <th>Số tiền</th>
                                <th>Danh mục</th>
                                <th>Ngày</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expenses as $expense)
                            <tr>
                                <td>{{ $expense->description }}</td>
                                <td><strong>{{ number_format($expense->amount) }} VND</strong></td>
                                <td>
                                    <span class="badge" style="background-color: {{ $expense->category->color }}">
                                        {{ $expense->category->name }}
                                    </span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($expense->date)->format('d/m/Y') }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('expenses.destroy', $expense) }}" method="POST"
                                              class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa khoản chi này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Chưa có khoản chi tiêu nào.</p>
                    <a href="{{ route('expenses.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Thêm khoản chi đầu tiên
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Thống kê nhanh -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Tổng quan</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">Tổng chi tiêu</small>
                    <h4 class="text-primary">{{ number_format($totalExpenses) }} VND</h4>
                </div>

                @if($currentBudget)
                <div class="mb-3">
                    <small class="text-muted">Ngân sách tháng {{ $currentBudget->month }}/{{ $currentBudget->year }}</small>
                    <h5>{{ number_format($currentBudget->amount) }} VND</h5>

                    @php
                        $percentage = ($totalExpenses / $currentBudget->amount) * 100;
                        $progressClass = $percentage > 100 ? 'bg-danger' : ($percentage > 80 ? 'bg-warning' : 'bg-success');
                    @endphp

                    <div class="progress mb-2" style="height: 20px;">
                        <div class="progress-bar {{ $progressClass }} progress-bar-striped progress-bar-animated"
                             style="width: {{ min($percentage, 100) }}%">
                            {{ round($percentage, 1) }}%
                        </div>
                    </div>

                    <small class="text-muted">
                        Đã chi: {{ number_format($totalExpenses) }} VND /
                        {{ number_format($currentBudget->amount) }} VND
                    </small>
                </div>
                @else
                <div class="alert alert-info">
                    <small>Chưa đặt ngân sách cho tháng này.
                    <a href="{{ route('budgets.create') }}" class="alert-link">Đặt ngay</a></small>
                </div>
                @endif
            </div>
        </div>

        <!-- Form thêm nhanh -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Thêm chi tiêu nhanh</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('expenses.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <input type="text" name="description" class="form-control" placeholder="Mô tả" required>
                    </div>
                    <div class="mb-2">
                        <input type="number" name="amount" class="form-control" placeholder="Số tiền" min="0" step="1000" required>
                    </div>
                    <div class="mb-2">
                        <select name="category_id" class="form-select" required>
                            <option value="">Chọn danh mục</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-plus me-1"></i>Thêm chi tiêu
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
