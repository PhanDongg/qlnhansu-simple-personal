@extends('layouts.backend')

@section('css_before')
    <!-- Page JS Plugins CSS -->
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables/buttons-bs4/buttons.bootstrap4.min.css') }}">
@endsection

@section('js_after')
    <!-- Page JS Plugins -->
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.print.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.flash.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.colVis.min.js') }}"></script>

    <!-- Page JS Code -->
    <script src="{{ asset('js/pages/tables_datatables.js') }}"></script>
@endsection

@section('content')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Chỉnh sửa khách hàng
                </h1>
                <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                    href="{{ route('customer.index') }}">
                    Trở về trang chủ
                    <i class="fas fa-undo"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Dynamic Table Full -->
        <div class="container">
            @if (Session::has('success'))
            <script>
                Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: 'Cập nhật bản ghi thành công',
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
                    text: 'Cập nhật bản ghi thất bại!',
                    footer: '<a href="">Đi đến trang trợ giúp.</a>'
                    })
            </script>
            @endif

            <form style="width: 100%" action="{{ route('customer.update', $customer->id) }}" method="post">
                @csrf
                @method('put')
                <div class="row">

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Họ tên</label>
                        <input type="text" tabindex="1" class="form-control" name="name" value="{{ $customer->name }}"
                            id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('name')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Số điện thoại</label>
                        <input type="text" tabindex="2" class="form-control" name="phone" required
                            value="{{ $customer->phone }}" id="exampleInputEmail1" aria-describedby="emailHelp">
                         <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('phone')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Email</label>
                        <input type="email" tabindex="9" name="email" required value="{{ $customer->email }}"
                            class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                         <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('email')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Skype </label>
                        <input type="text" tabindex="3" class="form-control" name="skype" value="{{ $customer->skype }}"
                            id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Địa chỉ</label>
                        <input type="text" tabindex="10" name="address" value="{{ $customer->address}}"
                            class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('address')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Khách hàng tiềm năng</label>
                            <select name="potential" tabindex="5" class="form-control" required value="{{ old('') }}"
                                id="">
                                <option @if($customer->potential == 0) selected @endif value="0">Không</option>
                                <option @if($customer->potential == 1) selected @endif  value="1">Có</option>
                            </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tệp khách hàng</label>
                            <select name="file" tabindex="5" class="form-control" required value="{{ old('loai_nhan_vien') }}"
                                id="">
                                <option @if($customer->file == 0) selected @endif value="0">Trong nước</option>
                                <option @if($customer->file == 1) selected @endif  value="1">Quốc tế</option>
                            </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="col-lg-12">
                        <button type="submit" tabindex="15" class="btn btn-primary ">Submit</button>
                    </div>
                </div>
            </form>
        </div>
        <!-- END Dynamic Table Full -->

        <!-- Dynamic Table with Export Buttons -->

        <!-- END Dynamic Table with Export Buttons -->
    </div>
    <!-- END Page Content -->
@endsection
