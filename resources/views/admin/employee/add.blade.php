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
            <a href="{{ url('admin/employee') }}" style="text-decoration: revert">Black</a>
            @if (Session::has('success'))
                <h3 style="color: blue; font-size: 15px !important; text-align: center">{{ Session::get('success') }}</h3>
            @endif
            @if (Session::has('error'))
                <h3 style="color: red; font-size: 15px !important;text-align: center">{{ Session::get('errors') }}</h3>
            @endif
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Dynamic Table Full -->
        <div class="container">
            <form style="width: 100%" action="{{ route('employee.store') }}" method="post">
                @csrf
                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Họ tên</label>
                        <input type="text" tabindex="1" class="form-control" name="name" required
                            value="{{ old('name') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('name')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tên chủ tài khoản</label>
                        <input type="text" name="account_name" tabindex="9" required value="{{ old('account_name') }}"
                            class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Số điện thoại</label>
                        <input type="text" tabindex="2" class="form-control" name="phone" required
                            value="{{ old('phone') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('phone')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Số tài khoản </label>
                        <input type="text" name="account_number" tabindex="10" required
                            value="{{ old('account_number') }}" class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('account_number')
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
                        <input type="text" name="branch" tabindex="11" required value="{{ old('branch') }}"
                            class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tài khoản đăng nhập </label>
                        <input type="text" tabindex="4" name="username" tabindex="8" required
                            value="{{ old('username') }}" class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('username')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày học việc</label>
                        <input type="date" name="apprentice_day" tabindex="12" value="{{ old('apprentice_day') }}"
                            class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>


                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Mật khẩu </label>
                        <input type="text" tabindex="5" name="password" tabindex="8" required
                            value="{{ old('password') }}" class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('password')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày thử việc</label>
                        <input type="date" name="probation_day" tabindex="13" value="{{ old('probation_day') }}"
                            class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>


                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày sinh</label>
                        <input type="date" tabindex="6" class="form-control" name="date_of_birth" required
                            value="{{ old('date_of_birth') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày làm chính thức</label>
                        <input type="date" name="official_day" tabindex="14" value="{{ old('official_day') }}"
                            class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Loại nhân viên</label>
                        <select name="type_of_employee" tabindex="7" class="form-control" required
                             id="">
                            <option value="{{ old('type_of_employee') }}">{{ old('type_of_employee') }}</option>
                            <option value="">--Loại nhân viên--</option>
                            <option value="Học việc">Học việc</option>
                            <option value="Thử việc">Thử việc</option>
                            <option value="Chính thức">Chính thức</option>
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Trạng thái nhân viên</label>
                        <select name="status" required class="form-control" tabindex="15"
                            id="">
                            <option value="{{ old('status') }}">{{ old('status') }}</option>
                            <option value="">--Trạng thái nhân viên--</option>
                            <option value="Đang làm việc">Đang làm việc</option>
                            <option value="Đã nghỉ việc">Đã nghỉ việc</option>
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Chức vụ</label>
                        <input type="text" class="form-control" tabindex="8" name="position" required
                            value="{{ old('position') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày nghỉ việc</label>
                        <input type="date" tabindex="16" name="quit_job_day" value="{{ old('quit_job_day') }}"
                            class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Giới tính</label>
                        <select name="sex" tabindex="7" class="form-control" required id="sex">
                            <option value="{{old('sex')}}">{{old('sex')}}</option>
                            <option value="Nam" selected>Nam</option>
                            <option value="Nu">Nữ</option>
                        </select>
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
