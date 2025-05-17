@extends('layouts.backend')

@section('js_after')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.4.0/cleave.min.js"></script>
    <script type="text/javascript">
        window.onload = function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        }
    </script>
    <script type="text/javascript">

        $('#approval_date').datepicker({
            dateFormat: "dd/mm/yy",
            autoclose: true,
            keyboardNavigation: false,
            todayHighlight: true,
            changeMonth: true,
            changeYear: true
        });
        $('#approval_date').keydown(false);

        $(document).ready(function() {
            new Cleave('#project_manager_salary', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
            new Cleave('#overtime_pay', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
            new Cleave('#improvised', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
             new Cleave('#bonus_work_result', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
            loadEmployees();

            $('#month').change(function() {
                loadEmployees();
                changeTitleMonthYear();
                loadNumber();
            })
            $('#year').change(function() {
                loadEmployees();
                changeTitleMonthYear();
                loadNumber();
            });
            $('#employee_id').change(function() {
                loadNumber();
            });

            function changeTitleMonthYear() {
                var year = $('#year').val();
                var month = $('#month').val();
                if (month == 1) {
                    $('#month-1').html("[12/" + (year - 1) + "]");

                } else if (month == 2) {
                    $('#month-1').html("[" + (month - 1) + "/" + year + "]");
                } else {
                    $('#month-1').html("[" + (month - 1) + "/" + year + "]");
                }
            }

            //Hiển thi mặc định title
            changeTitleMonthYear();
            // loadNumber();


            function loadEmployees() {
                var month = $('#month').val();
                var year = $('#year').val();
                var employee_id = $('#input_employee_id').val();
                $.ajax({
                    type: "GET",
                    url: "{{ route('getEmployee') }}",
                    data: {
                        month: month,
                        year: year,
                        employee_id: employee_id
                    },
                }).done(function(data) {
                    var html_option = '';
                    if (!data) {
                        html_option = '<option value="">--Chọn nhân viên--</option>';
                    } else {
                        html_option = '<option value="">--Chọn nhân viên--</option>';
                        data.forEach(function(item, index) {
                            html_option += '<option value="' + item.id + '"'
                            if (item.id == employee_id) {
                                html_option += ' selected="selected" '
                            }
                            html_option += '>' + item.name +
                                '</option>';
                        });
                        $('#employee_id').html(html_option);
                    }
                })
            };

            function loadNumber() {
                var month = $('#month').val();
                var year = $('#year').val();
                var employee_id = $('#employee_id').val();
                $.ajax({
                    type: "GET",
                    url: "{{ route('getNumber') }}",
                    data: {
                        month: month,
                        year: year,
                        employee_id: employee_id,
                    },
                }).done(function(data) {
                    if (data) {
                        $('#paid_leave').val(data[0]);
                        $('#unpaid_leave').val(data[1]);
                    }
                })
            };

            $('#refresh-other-benefits').click(function (){
                var month = $('#month').val();
                var year = $('#year').val();
                var employee_id = $('#employee_id').val();
                $.ajax({
                    type: "GET",
                    url: "{{ route('get-benefits-info') }}",
                    data: {
                        month: month,
                        year: year,
                        employee_id: employee_id,
                    },
                }).done(function (data) {
                    if (data) {
                        $('#other_benefits').val(data['other_benefits']);
                        $('#other_benefits_note').val(data['other_benefits_note']);
                    }
                })
            });


        });
    </script>
@endsection

@section('content')
    <!-- Hero -->
    <?php

    use Carbon\Carbon;
    ?>
    @include('sweetalert::alert')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Cập nhật lương tháng
                </h1>
            </div>
            <a href="{{ url('admin/salary') }}" style="text-decoration: revert">
                <i class="fas fa-caret-left"></i> Trở về
            </a>
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Info -->
        <!-- END Info -->
        <!-- Dynamic Table Full -->
        <div class="container">
            <form style="width: 100%" action="{{ route('salary.update', $salary->id) }}" method="post">
                @csrf
                @method('put')
                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tháng</label>
                        <select name="month" class="form-control" required id="month">
                            <option value="{{ old('month', $salary->month) }}">{{ $salary->month }}</option>
                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}"
                                    @if ($salary->month == $i) selected="selected" @endif>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày nghỉ không lương
                            (Ngày)</label>
                        <input type="text" id="unpaid_leave" class="form-control" tabindex="9" name="unpaid_leave"
                            required value="{{ $dataSalary->unpaid_leave }}" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Năm</label>
                        <select name="year" tabindex="2" class="form-control" required id="year">
                            <option value="{{ old('year', $salary->year) }}">{{ $salary->year }}</option>
                            @for ($i = -2; $i <= 2; $i++)
                                <option value="{{ Carbon::now()->year + $i }}"
                                    @if (Carbon::now()->year + $i == $salary->year) selected="selected" @endif>
                                    {{ Carbon::now()->year + $i }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Lương quản lý dự án tháng <span
                                id="month-1"></span>(Lh) - (VNĐ)</label>
                        <input type="text" class="form-control" tabindex="6" name="project_manager_salary"
                            id="project_manager_salary" required value="{{ $dataSalary->project_manager_salary }}" aria-de
                            scribedby="emailHelp">
                    </div>


                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Nhân viên</label>
                        <select name="employee_id" tabindex="3" id="employee_id" class="form-control" required>
                            <option value="">--Chọn nhân viên--</option>
                        </select>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Lương làm thêm giờ (Lt) - (VNĐ)</label>
                        <input type="text" tabindex="7" class="form-control" name="overtime_pay" id="overtime_pay"
                            required value="{{ $dataSalary->overtime_pay }}" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tổng số ngày công trong tháng (Ngày)</label>
                        <input type="number" tabindex="4" class="form-control" name="number_days_month" required
                            value="{{ $dataSalary->work_day }}" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Thưởng kết quả làm việc của kỳ
                            trước(Th) - (VNĐ)</label>
                        <input type="text" class="form-control" tabindex="6" name="bonus_work_result"
                            id="bonus_work_result" required
                            value="{{ isset($dataSalary->bonus_work_result) ? $dataSalary->bonus_work_result : 0 }}"
                            aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày nghỉ phép có lương (Ngày)</label>
                        <input type="text" id="paid_leave" class="form-control" tabindex="5" name="paid_leave" required
                            value="{{ $dataSalary->paid_leave }}" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ghi chú làm thêm giờ</label>
                        <input type="text" class="form-control" tabindex="6" name="note_bonus_work_result"
                               id="note_bonus_work_result"
                               value="{{ isset($dataSalary->note_bonus_work_result) ? $dataSalary->note_bonus_work_result : "" }}"
                               aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Đã ứng (VNĐ)</label>
                        <input type="text" class="form-control" tabindex="8" name="improvised" id="improvised" required
                            value="{{ $dataSalary->improvised }}" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Trợ cấp khác (VNĐ)</label>
                        <input type="text" class="form-control" tabindex="8" name="other_benefits" id="other_benefits"
                               value="{{ $dataSalary->other_benefits }}" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày duyệt</label>
                        <input autocomplete="off" type="text" tabindex="4" class="form-control" name="approval_date" id="approval_date"
                            value="{{ date('d/m/Y', strtotime($salary->approval_date)) }}" aria-describedby="emailHelp"  placeholder="dd/mm/yyyy">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ghi chú trợ cấp</label>
                        <input type="text" class="form-control" tabindex="8" name="other_benefits_note" id="other_benefits_note"
                               value="{{ $dataSalary->other_benefits_note }}" aria-describedby="emailHelp">

                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Trạng thái</label>
                        <div class="custom-control custom-switch custom-control-lg mb-2">
                            <input type="checkbox" value="1" class="custom-control-input" id="edit-status"
                                   name="status" {{ old('status', $salary->status) == 1 ? 'checked' : '' }}>
                            <label class="custom-control-label" for="edit-status"></label>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <a class="btn btn-primary" id="refresh-other-benefits">Lấy thông tin hỗ trợ từ nhật ký lương</a>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Số ngày nghỉ cố định</label>
                        <input type="text" class="form-control" tabindex="8" name="fixed_number_of_days_off" id="fixed_number_of_days_off" required
                               value="{{ !empty($dataSalary->fixed_number_of_days_off)?$dataSalary->fixed_number_of_days_off:0 }}" aria-describedby="emailHelp">

                    </div>

                    <input type="hidden" id="input_employee_id" name="input_employee_id"
                        value="{{ $salary->employee_id }}" />
                    <div class="col-lg-12">
                        <button type="submit" tabindex="10" class="btn btn-primary ">Submit</button>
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
