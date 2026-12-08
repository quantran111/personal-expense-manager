@extends('layouts.app')

@section('title', 'Chỉnh sửa Chi tiêu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Chỉnh sửa Khoản Chi</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('expenses.update', $expense) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="description" class="form-label">Mô tả <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="description" name="description"
                               value="{{ old('description', $expense->description) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Số tiền (VND) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="amount" name="amount"
                               value="{{ old('amount', $expense->amount) }}" min="0" step="1000" required>
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label">Danh mục <span class="text-danger">*</span></label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="">Chọn danh mục</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ (old('category_id', $expense->category_id) == $category->id) ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="date" class="form-label">Ngày <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="date" name="date"
                               value="{{ old('date', \Carbon\Carbon::parse($expense->date)->format('Y-m-d')) }}" required>

                    <div class="mb-3">
                        <label for="note" class="form-label">Ghi chú</label>
                        <textarea class="form-control" id="note" name="note" rows="3">{{ old('note', $expense->note) }}</textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Cập nhật
                        </button>
                        <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Quay lại
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
