@extends('layouts.backend')

@section('content')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Thêm nhân viên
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
            <form style="width: 100%" action="{{ route('nhanvien.store') }}" method="post">
                @csrf
                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Họ tên</label>
                        <input type="text" tabindex="1" class="form-control" name="ho_ten" required
                            value="{{ old('ho_ten') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('ho_ten')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tài khoản đăng nhập </label>
                        <input type="text" tabindex="9" name="username" tabindex="8" required value="{{ old('username') }}"
                            class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('username')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Số điện thoại</label>
                        <input type="text" tabindex="2" class="form-control" name="so_dien_thoai" required
                            value="{{ old('so_dien_thoai') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('so_dien_thoai')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Mật khẩu </label>
                        <input type="text" tabindex="10" name="password" tabindex="8" required value="{{ old('password') }}"
                            class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('password')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Email </label>
                        <input type="email" tabindex="3" class="form-control" name="email" required
                            value="{{ old('email') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Chi nhánh</label>
                        <input type="text" name="chi_nhanh" tabindex="11" required value="{{ old('chi_nhanh') }}"
                            class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày sinh</label>
                        <input type="date" tabindex="4" class="form-control" name="ngay_sinh" required
                            value="{{ old('ngay_sinh') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày học việc</label>
                        <input type="date" name="ngay_hoc_viec" tabindex="12" value="{{ old('ngay_hoc_viec') }}"
                            class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Loại nhân viên</label>
                        <select name="loai_nhan_vien" tabindex="5" class="form-control" required
                            value="{{ old('loai_nhan_vien') }}" id="">
                            <option value=""></option>
                            <option value="Học việc">Học việc</option>
                            <option value="Thử việc">Thử việc</option>
                            <option value="Chính thức">Chính thức</option>
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày thử việc</label>
                        <input type="date" name="ngay_thu_viec" tabindex="13" value="{{ old('ngay_thu_viec') }}"
                            class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Chức vụ</label>
                        <input type="text" class="form-control" tabindex="6" name="chuc_vu" required
                            value="{{ old('chuc_vu') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày làm chính thức</label>
                        <input type="date" name="ngay_lam_chinh_thuc" tabindex="14"
                            value="{{ old('ngay_lam_chinh_thuc') }}" class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tên chủ tài khoản</label>
                        <input type="text" name="tenchu_taikhoan" tabindex="7" required
                            value="{{ old('tenchu_taikhoan') }}" class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Trạng thái nhân viên</label>
                        <select name="trang_thai_nhan_vien" required class="form-control" tabindex="15"
                            value="{{ old('trang_thai_nhan_vien') }}" id="">
                            <option value=""></option>
                            <option value="Đang làm việc">Đang làm việc</option>
                            <option value="Đã nghỉ việc">Đã nghỉ việc</option>
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Số tài khoản </label>
                        <input type="text" name="so_tai_khoan" tabindex="8" required value="{{ old('so_tai_khoan') }}"
                            class="form-control" aria-describedby="emailHelp">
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
                        <input type="date" tabindex="13" name="ngay_nghi_viec" value="{{ old('ngay_nghi_viec')}}"
                            class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="col-lg-12">
                        <button type="submit" tabindex="16" class="btn btn-primary ">Submit</button>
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
