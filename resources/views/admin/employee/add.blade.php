@extends('layouts.backend')

@section('js_after')
    <script type="text/javascript">

        $('#date_of_birth').datepicker({
            format: "dd/mm/yyyy",
            autoclose: true,
            keyboardNavigation: false,
            todayHighlight: true
        });
        $('#date_of_birth').keydown(false);

        $('#apprentice_day').datepicker({
            format: "dd/mm/yyyy",
            autoclose: true,
            keyboardNavigation: false,
            todayHighlight: true
        });
        $('#apprentice_day').keydown(false);

        $('#probation_day').datepicker({
            format: "dd/mm/yyyy",
            autoclose: true,
            keyboardNavigation: false,
            todayHighlight: true
        });
        $('#probation_day').keydown(false);

        $('#official_day').datepicker({
            format: "dd/mm/yyyy",
            autoclose: true,
            keyboardNavigation: false,
            todayHighlight: true
        });
        $('#official_day').keydown(false);

        $('#quit_job_day').datepicker({
            format: "dd/mm/yyyy",
            autoclose: true,
            keyboardNavigation: false,
            todayHighlight: true
        });
        $('#quit_job_day').keydown(false);

        $('#submit').click(function (){
            let dateOfBirth =  $('#date_of_birth').val();
            let apprenticeDay =  $('#apprentice_day').val();
            let probationDay =  $('#probation_day').val();
            let officialDay =  $('#official_day').val();
            let quitJobDay =  $('#quit_job_day').val();

            $('#date_of_birth').val(dateOfBirth.split("/").reverse().join("-"));
            $('#apprentice_day').val(apprenticeDay.split("/").reverse().join("-"));
            $('#probation_day').val(probationDay.split("/").reverse().join("-"));
            $('#official_day').val(officialDay.split("/").reverse().join("-"));
            $('#quit_job_day').val(quitJobDay.split("/").reverse().join("-"));
        })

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
                    Thêm nhân viên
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
                        <label for="exampleInputEmail1" class="form-label">Ngày sinh</label>
                        <input type="text" tabindex="6" class="form-control" name="date_of_birth" required id="date_of_birth"
                               placeholder="dd/mm/yyyy"
                               value="{{ old('date_of_birth') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Giới tính</label>
                            <?php $arraySex = ['Nam' => 'Nam', 'Nu' => 'Nữ']; ?>
                        <select name="sex" tabindex="7" class="form-control" required id="sex">
                            @foreach ($arraySex as $key => $item)
                                <option value="{{ $key }}"
                                        @if ($key == old('sex', request()->sex)) selected="selected" @endif;>{{ $item }}
                                </option>
                            @endforeach;
                        </select>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Email </label>
                        <input type="email" tabindex="3" class="form-control" name="email" required
                               value="{{ old('email') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('email')
                                {{ $message }}
                                @enderror
                            </span>
                        </div>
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

                    <div class="w-100"></div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tên chủ tài khoản</label>
                        <input type="text" name="account_name" tabindex="9" required value="{{ old('account_name') }}"
                               class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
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
                        <label for="exampleInputEmail1" class="form-label">Chi nhánh</label>
                        <input type="text" name="branch" tabindex="11" required value="{{ old('branch') }}"
                            class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="w-100"></div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tài khoản đăng nhập </label>
                        <input type="text" tabindex="4" name="username" tabindex="8" required
                            value="{{ old('username') }}" class="form-control" aria-describedby="emailHelp" id="username">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('username')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <div class="p-re">
                            <label for="exampleInputEmail1" class="form-label">Mật khẩu </label>
                            <input type="password" tabindex="5" name="password" tabindex="8" required
                                   value="{{ old('password') }}" id="exampleInputEmail1" class="form-control input-password"
                                   aria-describedby="emailHelp">
                            <div class="text-note">
                                <ul>
                                    <li><span style="color: red">(*) </span> Mật khẩu chứa ít nhất 8 kí tự, 1 chữ hoa, 1 chữ
                                        thường và 1 chữ số.</li>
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
                        <label for="exampleInputEmail1" class="form-label">Email Click Up</label>
                        <input type="text" class="form-control" value="{{ old('email_click_up') }}" tabindex="9" name="email_click_up" required aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="w-100"></div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Loại nhân viên</label>
                            <?php $arrayTypeEmployee = ['Học việc' => 'Học việc', 'Thử việc' => 'Thử việc', 'Chính thức' => 'Chính thức']; ?>
                        <select name="type_of_employee" tabindex="7" class="form-control" required id="">
                            <option value="">--Loại nhân viên--</option>
                            @foreach ($arrayTypeEmployee as $key => $item)
                                <option value="{{ $key }}"
                                        @if ($key == old('type_of_employee', request()->type_of_employee)) selected="selected" @endif;>{{ $item }}
                                </option>
                            @endforeach;
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày học việc</label>
                        <input type="text" name="apprentice_day" tabindex="12" value="{{ old('apprentice_day') }}"
                               id="apprentice_day" placeholder="dd/mm/yyyy"
                            class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày thử việc</label>
                        <input type="text" name="probation_day" tabindex="13" value="{{ old('probation_day') }}"
                                id="probation_day" placeholder="dd/mm/yyyy"
                               class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày làm chính thức</label>
                        <input type="text" name="official_day" tabindex="14" value="{{ old('official_day') }}"
                               id="official_day" placeholder="dd/mm/yyyy"
                            class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Bộ phận công tác </label>
                        <input type="text" class="form-control" tabindex="8" name="working_department" required
                               value="{{ old('working_department') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Chức vụ</label>
                        <input type="text" class="form-control" tabindex="8" name="position" required
                            value="{{ old('position') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Vị trí công việc </label>
                        <input type="text" class="form-control" tabindex="8" name="job_position" required
                               value="{{ old('job_position') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Trạng thái nhân viên</label>
                            <?php $arrayStatus = ['Đang làm việc' => 'Đang làm việc', 'Đã nghỉ việc' => 'Đã nghỉ việc']; ?>
                        <select name="status" required class="form-control" tabindex="15" id="">
                            <option value="">--Chọn trạng thái--</option>
                            @foreach ($arrayStatus as $key => $item)
                                <option value="{{ $key }}"
                                        @if ($key == old('status', request()->status)) selected="selected" @endif;>{{ $item }}
                                </option>
                            @endforeach;
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày nghỉ việc</label>
                        <input type="text" tabindex="16" name="quit_job_day" value="{{ old('quit_job_day') }}"
                               id="quit_job_day" placeholder="dd/mm/yyyy"
                            class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="col-lg-12">
                        <button id="submit" type="submit" tabindex="16" class="btn btn-primary ">Submit</button>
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
