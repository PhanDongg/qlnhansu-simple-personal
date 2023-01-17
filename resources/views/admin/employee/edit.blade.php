@extends('layouts.backend')

@section('css_before')
@endsection

@section('js_after')
    <script type="text/javascript">
        $('#username').on('keypress', function (event) {
            var regex = new RegExp("^[a-zA-Z0-9.]+$");
            var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
            if (!regex.test(key)) {
                event.preventDefault();
                return false;
            }
        });
    </script>
@endsection

@section('content')
    @include('sweetalert::alert')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Cập nhật nhân viên
                </h1>
            </div>
            <a href="{{ url('admin/employee') }}" style="text-decoration: revert">
                <i class="fas fa-caret-left"></i> Trở về
            </a>
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Dynamic Table Full -->
        <div class="container">
            <form style="width: 100%" action="{{ route('employee.update', $employee->id) }}" method="post">
                @csrf
                @method('put')
                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Họ tên</label>
                        <input type="text" tabindex="1" class="form-control" name="name" required
                            value="{{ old('name', $employee->name) }}" aria-describedby="emailHelp">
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
                        <input type="text" name="account_name" tabindex="10" required
                            value="{{ old('account_name', $employee->account_name) }}" class="form-control"
                            aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Số điện thoại</label>
                        <input type="text" tabindex="2" class="form-control" name="phone" required
                            value="{{ old('phone', $employee->phone) }}" aria-describedby="emailHelp">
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
                        <input type="text" name="account_number" tabindex="11" required
                            value="{{ old('account_number', $employee->account_number) }}" class="form-control"
                            aria-describedby="emailHelp">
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
                            value="{{ old('email', $employee->email) }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('email')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Chi nhánh</label>
                        <input type="text" name="branch" tabindex="12" required
                            value="{{ old('branch', $employee->branch) }}" class="form-control"
                            aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tài khoản đăng nhập</label>
                        <input type="text" name="username" tabindex="4" required id="username"
                            value="{{ old('username', $employee->username) }}" class="form-control"
                            aria-describedby="emailHelp">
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
                        <input type="date" name="apprentice_day" tabindex="13"
                            value="{{ old('apprentice_day', $employee->apprentice_day) }}" class="form-control"
                            aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <div class="p-re">
                            <label for="exampleInputEmail1" class="form-label">Mật khẩu mới</label>
                            <input type="password" tabindex="4" name="password" tabindex="5"
                                value="{{ old('password') }}" class="form-control input-password" aria-describedby="emailHelp">
                            <div class="text-note">
                                <ul>
                                    <li><span style="color: red">(*) </span> Mật khẩu chứa ít nhất 8 kí tự, 1 chữ hoa, 1 chữ thường và 1 chữ số.</li>
                                </ul>
                            </div>
                        </div>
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
                        <input type="date" name="probation_day" tabindex="14"
                            value="{{ old('probation_day', $employee->probation_day) }}" class="form-control"
                            aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Nhập lại mật khẩu </label>
                        <input type="password" tabindex="5" name="password_confirmation" tabindex="6"
                            value="{{ old('password_confirmation') }}" class="form-control"
                            aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('password_confirmation')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày làm chính thức</label>
                        <input type="date" name="official_day" tabindex="15"
                            value="{{ old('official_day', $employee->official_day) }}" class="form-control"
                            aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày sinh</label>
                        <input type="date" tabindex="7" class="form-control" name="date_of_birth" required
                            value="{{ old('date_of_birth', $employee->date_of_birth) }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Trạng thái nhân viên</label>
                        <?php $arrayStatus = ['Đang làm việc' => 'Đang làm việc', 'Đã nghỉ việc' => 'Đã nghỉ việc']; ?>
                        <select name="status" required class="form-control" tabindex="16" id="">
                            @foreach ($arrayStatus as $key => $item)
                                <option value="{{ $key }}"
                                    @if ($key == $employee->status) selected="selected" @endif;>{{ $item }}
                                </option>
                            @endforeach;
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Loại nhân viên</label>
                        <?php $arrayTypeEmployee = ['Học việc' => 'Học việc', 'Thử việc' => 'Thử việc', 'Chính thức' => 'Chính thức']; ?>
                        <select name="type_of_employee" tabindex="8" class="form-control" required id="">
                            @foreach ($arrayTypeEmployee as $key => $item)
                                <option value="{{ $key }}"
                                    @if ($key == $employee->type_of_employee) selected="selected" @endif;>{{ $item }}
                                </option>
                            @endforeach;
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày nghỉ việc</label>
                        <input type="date" tabindex="17" name="quit_job_day"
                            value="{{ old('quit_job_day', $employee->quit_job_day) }}" class="form-control"
                            id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Chức vụ</label>
                        <input type="text" class="form-control" tabindex="9" name="position" required
                            value="{{ old('position', $employee->position) }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Giới tính</label>
                        <?php $arraySex = ['Nam' => 'Nam', 'Nu' => 'Nữ']; ?>
                        <select name="sex" tabindex="7" class="form-control" required id="sex">
                            @foreach ($arraySex as $key => $item)
                                <option value="{{ $key }}"
                                    @if ($key == $employee->sex) selected="selected" @endif;>{{ $item }}
                                </option>
                            @endforeach;
                        </select>
                    </div>

                    <div class="col-lg-12">
                        <button type="submit" tabindex="17" class="btn btn-primary ">Submit</button>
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
