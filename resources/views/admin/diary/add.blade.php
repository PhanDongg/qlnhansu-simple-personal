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

            $('#applicable_date').change(function() {
                loadEmployees();
                console.log('hello');
            })
            $('#end_date').change(function() {
                console.log('hello');
                loadEmployees();
            });

            $('#submit').click(function (){
                let applicableDate =  $('#applicable_date').val();
                let endDate =  $('#end_date').val();
                $('#applicable_date').val(applicableDate.split("/").reverse().join("-"));
                $('#end_date').val(endDate.split("/").reverse().join("-"));
            })

            function loadEmployees() {
                var applicable_date = $('#applicable_date').val();
                var end_date = $('#end_date').val();
                $.ajax({
                    type: "GET",
                    url: "{{ route('diary.employee') }}",
                    data: {
                        applicable_date: applicable_date,
                        end_date: end_date,
                    },
                }).done(function(data) {
                    var html_option = '';
                    if (!data) {
                        html_option = '<option value="">--Chọn nhân viên--</option>';
                    } else {
                        data.forEach(function(item, index) {
                            html_option += '<option value="' + item.id + '">' + item.name +
                                '</option>';
                        });
                        $('#employee').html(html_option);
                    }
                })
            };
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
                            value="{{ old('applicable_date') }}" aria-describedby="emailHelp" placeholder="dd/mm/yyyy">
                        <div id="emailHelp" class="form-text">
                            <div id="emailHelp" class="form-text">
                                @if (is_object($errors) && $errors->has('applicable_date'))
                                    <span style="color: red">
                                        <strong>{{ $errors->first('applicable_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Lương trung bình năm trước (VNĐ)</label>
                        <input type="text" class="form-control" tabindex="6" id="salary_last_year" name="salary_last_year"
                            required value="0" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày kết thúc</label>
                        <input type="text" class="form-control" id="end_date" tabindex="2" name="end_date" required
                            value="{{ old('end_date ') }}" aria-describedby="emailHelp" placeholder="dd/mm/yyyy">
                        <div id="emailHelp" class="form-text">
                            <div id="emailHelp" class="form-text">
                                @if (is_object($errors) && $errors->has('end_date'))
                                    <span style="color: red">
                                        <strong>{{ $errors->first('end_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Bảo hiểm (VNĐ)</label>
                        <input type="text" class="form-control" tabindex="7" id="insurance" name="insurance" required
                            value="0" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <div id="emailHelp" class="form-text">
                                @if (is_object($errors) && $errors->has('insurance'))
                                    <span style="color: red">
                                        <strong>{{ $errors->first('insurance') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Nhân viên</label>
                        <select name="employee_id" class="form-control" tabindex="3" required
                            value="{{ old('employee_id') }}" id="employee">
                            <option value="">--Chọn nhân viên--</option>

                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Quỹ công đoàn (VNĐ)</label>
                        <input type="text" class="form-control" tabindex="8" id="union_fund" name="union_fund" required
                            value="50000" aria-describedby="emailHelp">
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
                            required value="{{ old('month_salary') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            @if (is_object($errors) && $errors->has('month_salary'))
                                <span style="color: red">
                                    <strong>{{ $errors->first('month_salary') }}</strong>
                                </span>
                            @endif

                        </div>
                    </div>


                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Số ngày nghỉ phép của năm (Ngày)</label>
                        <input type="text" class="form-control" tabindex="9" id="" name="number_days_leave" required
                            value="0" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Trợ cấp quản lý (VNĐ)</label>
                        <input type="text" class="form-control" tabindex="5" id="subsidy" name="subsidy" required
                            value="0" aria-describedby="emailHelp">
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
