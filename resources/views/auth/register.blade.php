@extends('layouts.auth')

@section('title', 'Đăng ký tài khoản')
@section('page-title', 'Tạo tài khoản mới')

@section('content')
<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label">Họ và tên</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-user"></i></span>
            <input type="text" class="form-control" id="name" name="name"
                   value="{{ old('name') }}" required autofocus>
        </div>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
            <input type="email" class="form-control" id="email" name="email"
                   value="{{ old('email') }}" required>
        </div>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Mật khẩu</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <small class="text-muted">Ít nhất 8 ký tự</small>
    </div>

    <div class="mb-4">
        <label for="password_confirmation" class="form-label">Xác nhận mật khẩu</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
            <input type="password" class="form-control" id="password_confirmation"
                   name="password_confirmation" required>
        </div>
    </div>

    <button type="submit" class="btn btn-auth mb-3">
        <i class="fas fa-user-plus me-2"></i>Đăng ký
    </button>

    <div class="auth-links">
        <p>Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập ngay</a></p>
    </div>
</form>
@endsection
