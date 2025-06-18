@extends('layouts.backend')

@section('css_before')
@endsection

@section('js_after')
    <script type="text/javascript">

        function configureDatePicker(selector) {
            $(selector).datepicker({
                dateFormat: "dd/mm/yy",
                autoclose: true,
                keyboardNavigation: false,
                todayHighlight: true,
                changeMonth: true,
                changeYear: true
            });
            $(selector).keydown(false);
        }

        configureDatePicker('#date_of_birth');
        configureDatePicker('#apprentice_day');
        configureDatePicker('#probation_day');
        configureDatePicker('#official_day');
        configureDatePicker('#quit_job_day');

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

        $("#quit_job_day").keydown(function(event) {
            if (event.which == 8) {
                $(this).val("");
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
                        <label for="exampleInputEmail1" class="form-label">Ngày sinh test</label>
                        <input autocomplete="off" type="text" tabindex="3" class="form-control" name="date_of_birth" required
                               id="date_of_birth" placeholder="dd/mm/yyyy"
                               value="{{ date('d/m/Y',strtotime($employee->date_of_birth)) }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Giới tính</label>
                            <?php $arraySex = ['Nam' => 'Nam', 'Nu' => 'Nữ']; ?>
                        <select name="sex" tabindex="4" class="form-control" required id="sex">
                            @foreach ($arraySex as $key => $item)
                                <option value="{{ $key }}"
                                        @if ($key == $employee->sex) selected="selected" @endif;>{{ $item }}
                                </option>
                            @endforeach;
                        </select>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Email </label>
                        <input type="email" tabindex="5" class="form-control" name="email" required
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
                        <label for="exampleInputEmail1" class="form-label">Email Click Up</label>
                        <input type="text" class="form-control" tabindex="6" name="email_click_up" required
                               value="{{ old('email_click_up', $employee->email_click_up) }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="w-100"></div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tài khoản đăng nhập</label>
                        <input type="text" name="username" tabindex="7" required id="username"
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
                        <div class="p-re">
                            <label for="exampleInputEmail1" class="form-label">Mật khẩu mới</label>
                            <input type="password" tabindex="8" name="password"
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
                        <label for="exampleInputEmail1" class="form-label">Nhập lại mật khẩu </label>
                        <input type="password" tabindex="9" name="password_confirmation"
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

                    <div class="w-100"></div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tên chủ tài khoản</label>
                        <input type="text" name="account_name" tabindex="10" required
                            value="{{ old('account_name', $employee->account_name) }}" class="form-control"
                            aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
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
                        <label for="exampleInputEmail1" class="form-label">Chi nhánh</label>
                        <input type="text" name="branch" tabindex="12" required
                            value="{{ old('branch', $employee->branch) }}" class="form-control"
                            aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="w-100"></div>


                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Loại nhân viên</label>
                            <?php $arrayTypeEmployee = ['Học việc' => 'Học việc', 'Thử việc' => 'Thử việc', 'Chính thức' => 'Chính thức']; ?>
                        <select name="type_of_employee" tabindex="13" class="form-control" required id="">
                            @foreach ($arrayTypeEmployee as $key => $item)
                                <option value="{{ $key }}"
                                        @if ($key == $employee->type_of_employee) selected="selected" @endif;>{{ $item }}
                                </option>
                            @endforeach;
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày học việc</label>
                        <input autocomplete="off" type="text" name="apprentice_day" tabindex="14"
                               id="apprentice_day" placeholder="dd/mm/yyyy"
                            value="{{ date('d/m/Y',strtotime($employee->apprentice_day)) }}" class="form-control"
                            aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày thử việc</label>
                        <input autocomplete="off" type="text" name="probation_day" tabindex="15"
                               placeholder="dd/mm/yyyy" id="probation_day"
                            value="{{ date('d/m/Y',strtotime($employee->probation_day)) }}" class="form-control"
                            aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày làm chính thức</label>
                        <input autocomplete="off" type="text" name="official_day" tabindex="16"
                               placeholder="dd/mm/yyyy" id="official_day"
                            value="{{ date('d/m/Y',strtotime($employee->official_day)) }}" class="form-control"
                            aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Bộ phận công tác </label>
                        <input type="text" class="form-control" tabindex="17" name="working_department" required
                               value="{{ old('working_department',$employee->working_department) }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Chức vụ</label>
                        <input type="text" class="form-control" tabindex="18" name="position" required
                            value="{{ old('position', $employee->position) }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Vị trí công việc </label>
                        <input type="text" class="form-control" tabindex="19" name="job_position" required
                               value="{{ old( 'job_position',$employee->job_position) }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Trạng thái nhân viên</label>
                            <?php $arrayStatus = ['Đang làm việc' => 'Đang làm việc', 'Đã nghỉ việc' => 'Đã nghỉ việc']; ?>
                        <select name="status" required class="form-control" tabindex="20" id="">
                            @foreach ($arrayStatus as $key => $item)
                                <option value="{{ $key }}"
                                        @if ($key == $employee->status) selected="selected" @endif;>{{ $item }}
                                </option>
                            @endforeach;
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày nghỉ việc</label>
                        <input autocomplete="off" type="text" tabindex="21" name="quit_job_day"
                               id="quit_job_day" placeholder="dd/mm/yyyy"
                               value="{{ date('d/m/Y',strtotime($employee->quit_job_day)) }}" class="form-control"
                               aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Rate Time</label>
                        <input type="text" tabindex="20" name="employee_rate_time" value="{{ old('employee_rate_time',$employee->employee_rate_time) }}"
                               id="employee-rate-time" 
                            class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text"></div>
                    </div>



                    <div class="col-lg-12">
                        <button id="submit" type="submit" tabindex="22" class="btn btn-primary ">Submit</button>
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
