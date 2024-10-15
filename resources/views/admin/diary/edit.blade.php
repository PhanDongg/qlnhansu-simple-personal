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

            new Cleave('#other_benefits', {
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
            })
            $('#end_date').change(function() {
                loadEmployees();
            });


            function loadEmployees() {
                var applicable_date = $('#applicable_date').val();
                var end_date = $('#end_date').val();
                var id = $('#employee').val();
                console.log(id);
                $.ajax({
                    type: "GET",
                    url: "{{ route('diary.edit.employee') }}",
                    data: {
                        applicable_date: applicable_date,
                        end_date: end_date,
                        id: id,
                    },
                }).done(function(data) {
                    var html_option = '';
                    if (!data) {
                        html_option = '<option value="">--Chọn nhân viên--</option>';
                    } else {
                        data.forEach(function(item, index) {
                            html_option += '<option value="' + item.id + '" '+(item.id == id ? 'selected' : '')+' >' + item.name +'</option>';
                        });
                        $('#employee').html(html_option);
                    }
                })
            };

            $('#submit').click(function (){
                let val =  $('#end_date').val();
                $('#end_date').val(val.split("/").reverse().join("-"));
                let valApplicableDate =  $('#applicable_date').val();
                $('#applicable_date').val(valApplicableDate.split("/").reverse().join("-"));
            })

        });
    </script>
@endsection

@section('content')
    <!-- Hero -->
    @include('sweetalert::alert')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Cập nhật nhật ký lương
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
        <!-- Dynamic Table Full -->
        <div class="container">
            <form style="width: 100%" action="{{ route('diary.update', $diary->id) }}" method="post">
                @csrf
                @method('put')
                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Ngày áp dụng</label>
                        <input autocomplete="off" type="text" tabindex="1" class="form-control" name="applicable_date" required
                            value="{{ date('d/m/Y',strtotime($diary->applicable_date)) }}" id="applicable_date" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Lương trung bình năm trước (VNĐ)</label>
                        <input type="text" tabindex="6" class="form-control" name="salary_last_year" required
                            value="{{ $diary->salary_last_year }}" id="salary_last_year" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Ngày kết thúc</label>
                        <input autocomplete="off" type="text" tabindex="2" class="form-control" name="end_date" required
                            value="{{ date('d/m/Y', strtotime($diary->end_date)) }}" id="end_date" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <div id="emailHelp" class="form-text">
                            @if ($errors->has('end_date'))
                                <span style="color: red">
                                    <strong>{{ $errors->first('end_date') }}</strong>
                                </span>
                            @endif

                            </div>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Bảo hiểm (VNĐ)</label>
                        <input type="text" tabindex="7" class="form-control" name="insurance" required
                            value="{{ $diary->insurance }}" id="insurance" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <div id="emailHelp" class="form-text">
                            @if ($errors->has('insurance'))
                                <span style="color: red">
                                    <strong>{{ $errors->first('insurance') }}</strong>
                                </span>
                            @endif

                            </div>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Nhân viên</label>
                        <select name="employee_id" tabindex="3" class="form-control" required  id="employee">
                            <option value="{{old('employee_id',$diary->employee_id) }}" selected >{{ $diary->employee->name }} </option>
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Quỹ công đoàn (VNĐ)</label>
                        <input type="text" tabindex="8" class="form-control" name="union_fund" required
                            value="{{ $diary->union_fund }}" id="union_fund" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <div id="emailHelp" class="form-text">
                            @if ($errors->has('union_fund'))
                                <span style="color: red">
                                    <strong>{{ $errors->first('union_fund') }}</strong>
                                </span>
                            @endif

                            </div>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Lương tháng (VNĐ)</label>
                        <input type="text" tabindex="4" class="form-control" name="month_salary" required
                            value="{{ $diary->month_salary }}" id="month_salary" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                        @if ($errors->has('month_salary'))
                                <span style="color: red">
                                    <strong>{{ $errors->first('month_salary') }}</strong>
                                </span>
                            @endif

                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Số ngày nghỉ phép của năm (Ngày)</label>
                        <input type="text" class="form-control" tabindex="9" id="number_days_leave"
                            name="number_days_leave" required value="{{ $diary->number_days_leave }}"
                            aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Trợ cấp quản lý (VNĐ)</label>
                        <input type="text" tabindex="5" class="form-control" name="subsidy" required
                            value="{{ $diary->subsidy }}" id="subsidy" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <div id="emailHelp" class="form-text">
                            @if ($errors->has('subsidy'))
                                <span style="color: red">
                                    <strong>{{ $errors->first('subsidy') }}</strong>
                                </span>
                            @endif

                            </div>
                        </div>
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
