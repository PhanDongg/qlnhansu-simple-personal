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
                    Cập nhật nhân viên
                </h1>
            </div>
            <a href="{{ url('admin/nhanvien') }}" style="text-decoration: revert">Black</a>
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Dynamic Table Full -->
        <div class="container">
            @if (Session::has('thanhcong'))
                <h3 style="color: blue; font-size: 15px !important;">{{ Session::get('thanhcong') }}</h3>
            @endif
            @if (Session::has('thatbai'))
                <h3 style="color: red; font-size: 15px !important;">{{ Session::get('thatbai') }}</h3>
            @endif
            <form style="width: 100%" action="{{ route('nhanvien.update', $nhanvien->id) }}" method="post">
                @csrf
                @method('put')
                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Họ tên</label>
                        <input type="text" tabindex="1" class="form-control" name="ho_ten" required value="{{ $nhanvien->ho_ten }}"
                            id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('ho_ten')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="example-text-input">Mật khẩu mới</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            id="example-text-input" name="password" placeholder="Mật khẩu mới">
                        @error('password')
                            <span class="invalid-feedback">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>



                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Số điện thoại</label>
                        <input type="text" tabindex="2" class="form-control" name="so_dien_thoai" required
                            value="{{ $nhanvien->so_dien_thoai }}" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('so_dien_thoai')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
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

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Email </label>
                        <input type="email" tabindex="3" class="form-control" name="email" required value="{{ $nhanvien->email }}"
                            id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Chi nhánh</label>
                        <input type="text" tabindex="9" name="chi_nhanh" required value="{{ $nhanvien->chi_nhanh }}"
                            class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày sinh</label>
                        <input type="date" tabindex="4" class="form-control" name="ngay_sinh" required
                            value="{{ $nhanvien->ngay_sinh }}" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>


                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày học việc</label>
                        <input type="date" tabindex="10" name="ngay_hoc_viec" value="{{ $nhanvien->ngay_hoc_viec }}"
                            class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Loại nhân viên</label>
                        <select name="loai_nhan_vien" tabindex="5" class="form-control" required value="{{ old('loai_nhan_vien') }}"
                            id="">
                            <option value="{{ $nhanvien->loai_nhan_vien }}">{{ $nhanvien->loai_nhan_vien }}</option>
                            <option value=""></option>
                            <option value="Học việc">Học việc</option>
                            <option value="Thử việc">Thử việc</option>
                            <option value="Chính thức">Chính thức</option>
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày thử việc</label>
                        <input type="date" tabindex="11" name="ngay_thu_viec" value="{{ $nhanvien->ngay_thu_viec }}"
                            class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Chức vụ</label>
                        <input type="text"  tabindex="6" class="form-control" name="chuc_vu" required
                            value="{{ $nhanvien->chuc_vu }}" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày làm chính thức</label>
                        <input type="date" tabindex="12" name="ngay_lam_chinh_thuc" value="{{ $nhanvien->ngay_lam_chinh_thuc }}"
                            class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tên chủ tài khoản</label>
                        <input type="text" tabindex="7" name="tenchu_taikhoan" required value="{{ $nhanvien->tenchu_taikhoan }}"
                            class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Trạng thái nhân viên</label>
                        <select name="trang_thai_nhan_vien" tabindex="14" class="form-control" required
                            value="{{ $nhanvien->trang_thai_nhan_vien }}" id="">
                            <option value="{{ $nhanvien->trang_thai_nhan_vien }}">
                                {{ $nhanvien->trang_thai_nhan_vien }}
                            </option>
                            <option value=""></option>
                            <option value="Đang làm việc">Đang làm việc</option>
                            <option value="Đã nghỉ việc">Đã nghỉ việc</option>
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Số tài khoản </label>
                        <input type="text" tabindex="8" name="so_tai_khoan" required value="{{ $nhanvien->so_tai_khoan }}"
                            class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('so_tai_khoan')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày nghỉ việc</label>
                        <input type="date" tabindex="13" name="ngay_nghi_viec" value="{{ $nhanvien->ngay_nghi_viec }}"
                            class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tài khoản đăng nhập</label>
                        <input type="text" tabindex="8" name="username" required value="{{ $nhanvien->username }}"
                            class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('username')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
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
