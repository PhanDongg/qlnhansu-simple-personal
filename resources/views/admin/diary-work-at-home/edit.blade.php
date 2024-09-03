@extends('layouts.backend')

@section('css_before')
    <style>
        .button-hrm-load,
        .buttonload {
            background-color: #04AA6D;
            border: none;
            color: white;
            padding: 1px 24px;
            font-size: 16px;
        }

        /* Add a right margin to each icon */
        .fa {
            margin-left: -12px;
            margin-right: 8px;
        }
    </style>
@endsection

@section('js_after')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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

            $('#start_date').datepicker({
                dateFormat: "dd/mm/yy",
                autoclose: true,
                keyboardNavigation: false,
                todayHighlight: true,
                changeMonth: true,
                changeYear: true
            });
            $('#start_date').keydown(false);


            $('#end_date').datepicker({
                dateFormat: "dd/mm/yy",
                autoclose: true,
                keyboardNavigation: false,
                todayHighlight: true,
                changeMonth: true,
                changeYear: true
            });
            $('#end_date').keydown(false);


            function loadEmployees() {
                var start_date = $('#start_date').val();
                var end_date = $('#end_date').val();
                var id = $('#employee').val();
                console.log(id);
                $.ajax({
                    type: "GET",
                    url: "{{ route('diary-work-at-home.employee') }}",
                    data: {
                        start_date: start_date,
                        end_date: end_date,
                        id: id,
                    },
                }).done(function(data) {
                    var html_option = '';
                    if (!data) {
                        html_option = '<option value="">--Chọn nhân viên--</option>';
                    } else {
                        data.forEach(function(item, index) {
                            html_option = '<option value="">--Chọn nhân viên--</option>';
                            html_option += '<option value="' + item.id + '" '+(item.id == id ? 'selected' : '')+' >' + item.name +'</option>';
                        });
                        $('#employee').html(html_option);
                    }
                })
            };


            $('#employee').change(function (){
                let numberEmployee = $('#number_employee');
                let numberEmployeeInput = $('#number_employee_input');
                //check toàn công ty;
                if($(this).val()==0){
                    numberEmployee.removeClass('display');
                }else {
                    numberEmployee.addClass('display');
                    numberEmployeeInput.val(1);
                }
            })

            $('#sync-from-clickup').click(function (){
                $('.buttonload').removeClass('d-none');
                let employeeId = $('#employee').val();
                let startDate = $('#start_date').val();
                let endDate = $('#end_date').val();

                $.ajax({
                    type: "GET",
                    url: "{{ route('diary-work-at-home.sync-clickup') }}",
                    data: {
                        employee_id : employeeId,
                        start_date : startDate,
                        end_date : endDate
                    },
                }).done(function (data){
                    if (data!==''){
                        console.log(data);
                        $('#performance').val(data.time);
                        $('.buttonload').addClass('d-none');
                        swal.fire(
                            'Đồng bộ thành công với những nhân viên  ' + data.list_employee,
                            '',
                            'success'
                        );

                    }
                }).fail(function (data){
                    $('#performance').val(data);
                    $('.buttonload').addClass('d-none');
                    swal.fire(
                        data.responseJSON.error,
                        '',
                        'error'
                    );
                })
            })

            $('#sync-from-hrm').click(function (){
                $('.button-hrm-load').removeClass('d-none');
            })

            $('#submit').click(function (event) {


                var performanceInput = $('#performance');
                if (performanceInput.val() === '') {
                    performanceInput.val(0);
                }

                var hrmPerformanceInput = $('#hrm_performance');
                if (hrmPerformanceInput.val() === '') {
                    hrmPerformanceInput.val(0);
                }

                $('#form').submit();
            });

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
                    Cập nhật nhật ký làm ở nhà
                </h1>
            </div>
            <a href="{{ url('admin/diary-work-at-home') }}" style="text-decoration: revert">
                <i class="fas fa-caret-left"></i> Trở về
            </a>
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Dynamic Table Full -->
        <div class="container">
            <form style="width: 100%" action="{{ route('diary-work-at-home.update', $diary->id) }}" method="post">
                @csrf
                @method('put')
                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Ngày áp dụng</label>
                        <input autocomplete="off" type="text" tabindex="1" class="form-control" name="start_date" required
                            value="{{ date('d/m/Y', strtotime($diary->start_date)) }}" id="start_date" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Ngày kết thúc</label>
                        <input autocomplete="off" type="text" tabindex="2" class="form-control" name="end_date" required
                               value="{{ date('d/m/Y', strtotime($diary->end_date)) }} " id="end_date" aria-describedby="emailHelp"
                               placeholder="dd/mm/yyyy">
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
                        <label for="exampleInputEmail1" class="form-label">Thời gian làm ở nhà</label>
                        <select name="time" class="form-control" tabindex="3" required
                                id="time">
                            <?php $timeOptions = [0=>'Cả ngày',1=>'Buổi sáng', 2=>'Buổi chiều'] ?>
                            @foreach($timeOptions as $key => $option)
                                <option value="{{ $key  }}" {{ $key==$diary->time?'selected':'' }} >{{ $option }} </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Lý do</label>
                        <input type="text" tabindex="6" class="form-control" name="reason" required
                            value="{{ $diary->reason }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Đối tượng</label>
                        <select name="employee_id" tabindex="3" class="form-control" required  id="employee">
                            <option value="0" >Toàn Công Ty </option>
                            @foreach($employee as $employ)
                                <option value="{{ $employ->id  }}" {{ $employ->id==$diary->employee_id?'selected':'' }} >{{ $employ->name }} </option>
                            @endforeach
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Hiệu quả đạt được outsource (h)</label>
                        <input type="number" step="0.01" tabindex="7" class="form-control" name="performance"
                            value="{{ $diary->performance }}" id="performance" aria-describedby="emailHelp" id="performance">
                        <div class="sync-from-clickup-wrapper">
                            <a id="sync-from-clickup" href="javascript:void(0);">Đồng bộ từ Clickup</a>
                            <button class="buttonload d-none">
                                <i class="fa fa-refresh fa-spin"></i>Loading
                            </button>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6 {{ $diary->employee_id!==0?'display':'' }}" id="number_employee">
                        <label for="number_employee" class="form-label">Số Người</label>
                        <input id="number_employee_input" type="number" tabindex="1" class="form-control" name="number_employee" required
                               value="{{ !empty($diary->number_employee)?$diary->number_employee:1 }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('reason')
                                {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Hiệu quả đạt được dự án trong nước (h)</label>
                        <input type="number" step="0.01" tabindex="7" class="form-control" name="hrm_performance"
                               value="{{ $diary->hrm_performance }}" id="hrm_performance" aria-describedby="emailHelp" id="hrm_performance">
                        <div class="sync-from-hrm-wrapper">
                            <a id="sync-from-hrm" href="javascript:void(0);">Đồng bộ từ HRM</a>
                            <button class="button-hrm-load d-none">
                                <i class="fa fa-refresh fa-spin"></i>Loading
                            </button>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <button type="submit" id="submit" tabindex="10" class="btn btn-primary ">Submit</button>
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
