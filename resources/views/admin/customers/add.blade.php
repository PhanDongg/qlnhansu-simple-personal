@extends('layouts.backend')

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Thêm khách hàng
                </h1>
                <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                    href="{{ route('customer.index') }}">
                    Trở về trang chủ
                    <i class="fas fa-undo"></i>
                </a>
            </div>
            @if (Session::has('success'))
                <script>
                    Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: 'Thêm bản ghi thành công',
                    showConfirmButton: false,
                    timer: 1500
                    })
                </script>

            @endif
            @if (Session::has('error'))
                <script>
                    Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Thêm bản ghi thất bại!',
                    footer: '<a href="">Đi đến trang trợ giúp.</a>'
                    })
                </script>
            @endif
            @if (Session::has('exits'))
                <script>
                    Swal.fire({
                    icon: 'info',
                    title: 'Done!',
                    text: 'Bản ghi này đã tồn tại.',
                    footer: '<a href="{{route()}}">Xem chi tiết</a>'
                    })
                </script>
            @endif
        </div>

    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content block-content-full">
                <form action="{{ route('customer.store') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="row push">
                        <div class="col-lg-4"></div>
                        <div class="col-lg-8 col-xl-5">

                            <div class="form-group">
                                <label for="example-text-input">Họ tên <span class="text-danger">*</span></label>
                                 <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="example-text-input" name="name" placeholder="Nhập tên người dùng"
                                    value="{{ old('name') }}">
                                @error('name')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="example-text-input">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                    id="example-text-input" name="phone" placeholder="Nhập số điện thoại"
                                    value="{{ old('phone') }}">
                                @error('phone')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="example-email-input">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="example-email-input" name="email" placeholder="Email" value="{{ old('email') }}">
                                    @error('email')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="example-text-input">Skype</label>
                                <input type="text" class="form-control @error('') is-invalid @enderror"
                                    id="example-text-input" name="skype" placeholder="Skype"
                                    value="{{ old('') }}">
                            </div>

                            <div class="form-group">
                                <label for="example-email-input">Địa chỉ <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('address') is-invalid @enderror"
                                    id="example-email-input" name="address" placeholder="Địa chỉ"
                                    value="{{ old('address') }}">
                                @error('address')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Khách hàng tiềm năng</label>
                                <div class="custom-control custom-switch custom-control-lg mb-2">

                                <select name="potential" tabindex="5" class="form-control" required>
                                <option value="1">Có</option>
                                <option value="0">Không</option>
                                </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Tệp khách hàng </label>
                                  <select name="file" tabindex="5" class="form-control" required value="{{ old('') }}"
                                id="">
                                <option value="0">Trong nước</option>
                                <option value="1">Quốc Tế</option>
                                </select>
                                @error('group')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                        </div>
                    </div>
                    <div class="row items-push">
                        <div class="col-lg-7 offset-lg-4">
                            <button type="submit" class="btn btn-alt-primary">Thêm mới</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
