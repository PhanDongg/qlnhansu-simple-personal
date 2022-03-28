@extends('layouts.backend')

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Cập nhật người dùng
                </h1>
            </div>
            <a href="{{ url('admin/user') }}" style="text-decoration: revert">Black</a>
            @if (Session::has('thanhcong'))
                <h3 style="color: blue; font-size: 15px !important; text-align: center">{{ Session::get('thanhcong') }}</h3>
            @endif
            @if (Session::has('thatbai'))
                <h3 style="color: red; font-size: 15px !important;text-align: center">{{ Session::get('thatbai') }}</h3>
            @endif
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content block-content-full">
                <form action="{{ route('user.update', $user->id) }}" method="post">
                    @csrf
                    @method('put')
                    <div class="row push">
                        <div class="col-lg-4"></div>
                        <div class="col-lg-8 col-xl-5">
                            <div class="form-group">
                                <label for="example-text-input">Họ tên <span class="text-danger">*</span></label>
                                <input type="text" required class="form-control @error('name') is-invalid @enderror"
                                    id="example-text-input" name="name" placeholder="Họ tên"
                                    value="{{ old('name', $user->name) }}">
                                @error('name')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="example-email-input">Email <span class="text-danger">*</span></label>
                                <input type="email" required class="form-control @error('email') is-invalid @enderror"
                                    id="example-email-input" name="email" placeholder="Email"
                                    value="{{ old('email', $user->email) }}">
                                @error('email')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="example-text-input">Tên đăng nhập <span class="text-danger">*</span></label>
                                <input type="text" required class="form-control @error('username') is-invalid @enderror"
                                    id="example-text-input" name="username" placeholder="Tên đăng nhập"
                                    value="{{ old('username', $user->username) }}">
                                @error('username')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="example-email-input">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" required class="form-control @error('phone') is-invalid @enderror"
                                    id="example-email-input" name="phone" placeholder="Số điện thoại"
                                    value="{{ old('phone', $user->phone) }}">
                                @error('phone')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Trạng thái</label>
                                <div class="custom-control custom-switch custom-control-lg mb-2">
                                    <input type="checkbox" class="custom-control-input" id="example-sw-custom-lg1"
                                        name="status" {{ old('status', $user->status) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="example-sw-custom-lg1"></label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Nhóm <span class="text-danger">*</span></label>
                                <select class="custom-select @error('group') is-invalid @enderror" required
                                    id="example-select-custom" name="group">
                                    <option value="">Please select</option>
                                    <option value="1" {{ old('group', $user->group) == 1 ? 'selected' : '' }}>Admin</option>
                                    <option value="2" {{ old('group', $user->group) == 2 ? 'selected' : '' }}>Kế toán
                                    </option>
                                </select>
                                @error('group')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="example-text-input">Mật khẩu mới</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="example-text-input" name="password" placeholder="Mật khẩu mới">
                                @error('password')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="example-text-input">Nhập lại mật khẩu mới</label>
                                <input type="password"
                                    class="form-control @error('password_confirmation') is-invalid @enderror"
                                    id="example-text-input" name="password_confirmation"
                                    placeholder="Nhập lại mật khẩu mới">
                                @error('password_confirmation')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row items-push">
                        <div class="col-lg-7 offset-lg-4">
                            <button type="submit" class="btn btn-alt-primary">Cập nhật</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
