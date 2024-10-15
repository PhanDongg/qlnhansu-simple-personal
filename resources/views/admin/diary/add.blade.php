@extends('layouts.backend')

@section('css_before')
@endsection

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
        $(document).ready(function() {

            $('#applicable_date').datepicker({
                dateFormat: "dd/mm/yy",
                autoclose: true,
                keyboardNavigation: false,
                todayHighlight: true,
                changeMonth: true,
                changeYear: true
            });
            $('#applicable_date').keydown(false);

            $('#end_date').datepicker({
                dateFormat: "dd/mm/yy",
                autoclose: true,
                keyboardNavigation: false,
                todayHighlight: true,
                changeMonth: true,
                changeYear: true
            });
            $('#end_date').keydown(false);

            new Cleave('#month_salary', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
            new Cleave('#subsidy', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
            new Cleave('#union_fund', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
            new Cleave('#insurance', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
            new Cleave('#salary_last_year', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });

            new Cleave('#other_benefits', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });


            $('#submit').click(function (){
                let applicableDate =  $('#applicable_date').val();
                let endDate =  $('#end_date').val();
                $('#applicable_date').val(applicableDate.split("/").reverse().join("-"));
                $('#end_date').val(endDate.split("/").reverse().join("-"));
            })

            function loadEmployees() {

                $.ajax({
                    type: "GET",
                    url: "{{ route('advance-salary.employee') }}",
                }).done(function(data) {
                    var html_option = '';

                    var selected = $('#employee_hidden').val();

                    html_option = '<option value="">--Chọn nhân viên--</option>';
                    data.forEach(function(item, index) {
                        let selectedValue = (selected !== '' && selected == item.id) ? ' selected' : '';
                        html_option += '<option value="' + item.id + '"' + selectedValue + '>' + item.name + '</option>';
                    });
                    $('#employee').html(html_option);

                })
            };

            loadEmployees();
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
                    Thêm nhật ký lương
                </h1>
            </div>
            <a href="{{ url('admin/diary') }}" style="text-decoration: revert">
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
            <form style="width: 100%" action="{{ route('diary.store') }}" method="post">
                @csrf

                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày áp dụng</label>
                        <input type="text" class="form-control" id="applicable_date" tabindex="1" name="applicable_date"
                            value="{{ !empty($diary)?date('d/m/Y', strtotime($diary['applicable_date'])):'' }}" aria-describedby="emailHelp" placeholder="dd/mm/yyyy">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Lương trung bình năm trước (VNĐ)</label>
                        <input type="text" class="form-control" tabindex="6" id="salary_last_year" name="salary_last_year"
                            required value="{{ !empty($diary)?$diary['average_annual_salary']:"" }}" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày kết thúc</label>
                        <input type="text" class="form-control" id="end_date" tabindex="2" name="end_date" required
                            value="{{ !empty($diary)?$diary['end_date']:'' }}" aria-describedby="emailHelp" placeholder="dd/mm/yyyy">
                        @if (is_object($errors) && $errors->has('end_date'))
                            <span style="color: red">
                                        <strong>{{ $errors->first('end_date') }}</strong>
                                    </span>
                        @endif
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Bảo hiểm (VNĐ)</label>
                        <input type="text" class="form-control" tabindex="7" id="insurance" name="insurance" required
                            value="{{ !empty($diary)?$diary['insurance']:'' }}" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Nhân viên</label>
                        <input type="hidden" id="employee_hidden" value="{{ !empty($diary)?$diary['employee_id']:'' }}">
                        <select name="employee_id" class="form-control" tabindex="3" required
                            value="" id="employee">
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Quỹ công đoàn (VNĐ)</label>
                        <input type="text" class="form-control" tabindex="8" id="union_fund" name="union_fund" required
                            value="{{ !empty($diary)?$diary['union_fund']:'' }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <div id="emailHelp" class="form-text">
                                @if (is_object($errors) && $errors->has('union_fund'))
                                    <span style="color: red">
                                        <strong>{{ $errors->first('union_fund') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Lương tháng (VNĐ)</label>
                        <input type="text" class="form-control" tabindex="4" id="month_salary" name="month_salary"
                            required value="{{ !empty($diary)?$diary['month_salary']:"" }}" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Số ngày nghỉ phép của năm (Ngày)</label>
                        <input type="text" class="form-control" tabindex="9" id="" name="number_days_leave" required
                            value="{{ !empty($diary)?$diary['total_annual_leave']:"" }}" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Trợ cấp quản lý (VNĐ)</label>
                        <input type="text" class="form-control" tabindex="5" id="subsidy" name="subsidy" required
                            value="{{ !empty($diary)?$diary['subsidy']:"" }}" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Trợ cấp khác (VNĐ)</label>
                        <input type="text" class="form-control" tabindex="9" id="other_benefits" name="other_benefits" required
                               value="{{ !empty($diary)?$diary['other_benefits']:"" }}" aria-describedby="emailHelp">
                    </div>

                    <div class="offset-6 mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ghi chú trợ cấp</label>
                        <input type="text" class="form-control" tabindex="9" id="" name="other_benefits_note" required
                               value="{{ !empty($diary)?$diary['other_benefits_note']:"" }}" aria-describedby="emailHelp">
                    </div>

                    <div class="col-lg-12">
                        <button id="submit" type="submit" tabindex="10" class="btn btn-primary ">Submit</button>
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
