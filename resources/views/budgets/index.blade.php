@extends('layouts.app')

@section('title', 'Quản lý Ngân sách')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Quản lý Ngân sách</h5>
                <a href="{{ route('budgets.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i>Thêm ngân sách
                </a>
            </div>
            <div class="card-body">
                @if($budgets->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Tháng/Năm</th>
                                <th>Ngân sách</th>
                                <th>Đã chi</th>
                                <th>Còn lại</th>
                                <th>Tỷ lệ</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($budgets as $budget)
                            <tr>
                                <td>
                                    <strong>Tháng {{ $budget->month }}/{{ $budget->year }}</strong>
                                    @if($budget->month == date('m') && $budget->year == date('Y'))
                                        <span class="badge bg-info">Hiện tại</span>
                                    @endif
                                </td>
                                <td>{{ number_format($budget->amount) }} VND</td>
                                <td>{{ number_format($budget->spent) }} VND</td>
                                <td>
                                    <span class="{{ $budget->remaining < 0 ? 'text-danger' : 'text-success' }}">
                                        {{ number_format($budget->remaining) }} VND
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $progressClass = $budget->percentage > 100 ? 'bg-danger' :
                                                        ($budget->percentage > 80 ? 'bg-warning' : 'bg-success');
                                    @endphp
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar {{ $progressClass }}"
                                             style="width: {{ min($budget->percentage, 100) }}%">
                                            {{ round($budget->percentage, 1) }}%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('budgets.edit', $budget) }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('budgets.destroy', $budget) }}" method="POST"
                                              onsubmit="return confirm('Bạn có chắc chắn muốn xóa ngân sách này?')">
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
                    <i class="fas fa-chart-pie fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Chưa có ngân sách nào được đặt.</p>
                    <a href="{{ route('budgets.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Thêm ngân sách đầu tiên
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
