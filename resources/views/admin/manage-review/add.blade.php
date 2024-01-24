@extends('layouts.backend')

@section('css_before')
@endsection

@section('js_after')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.4.0/cleave.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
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
        ClassicEditor
            .create( document.querySelector( '#editor' ) )
            .then( editor => {
                console.log( editor );
            } )
            .catch( error => {
                console.error( error );
            } );

        $(document).ready(function() {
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

            configureDatePicker('#start_date');
            configureDatePicker('#end_date');
            configureDatePicker('#apply_from_date');

            ['#salary', '#reward', '#management_allowance', '#average_annual_salary'].forEach(function(id) {
                new Cleave(id, {
                    numeral: true,
                    numeralThousandsGroupStyle: 'thousand'
                });
            });

            loadEmployees();

            $('#start_date').on('change',function (){
                let startDate = $(this).val();
                let endDate = $('#end_date').val();
                if( (startDate!=='') && (endDate !=='') ){
                    generateScoreInformation(startDate,endDate);
                }
            });

            $('#end_date').on('change',function (){
                let startDate = $('#start_date').val();
                let endDate = $(this).val();
                if( (startDate!=='') && (endDate !=='') ){
                    generateScoreInformation(startDate,endDate);
                }
            });

            function generateScoreInformation(startDate,endDate){

                let listStartDate = startDate.split('/');
                let listEndDate = endDate.split('/');

                let startMonth = parseInt(listStartDate[1]);
                let endMonth = parseInt(listEndDate[1]);
                if(startMonth > endMonth){
                    swal({
                        title: 'Tháng review không hợp lệ',
                        text: 'Vui lòng chọn lại tháng đánh giá',
                        icon: "warning",
                        dangerMode: true,
                    })
                } else {
                    let htmlTable = '';
                    $('#table-score-information').find('tbody').empty();
                    for(var i = startMonth; i <= endMonth ; i++){
                        htmlTable += '<tr> <td>Tháng ' + i +
                            '</td> <td> ' +
                            '<input type="text" class="form-control targets-month-' + i  + '"> </td> <td> ' +
                            '<input type="text" class="form-control real-time-outsource-month-' + i + '"> </td> <td> ' +
                            '<input type="text" class="form-control real-time-edit-outsource-month-' + i + '"> </td> <td> ' +
                            '<input type="text" class="form-control real-time-local-month-' + i + '"> </td> <td> ' +
                            '<input type="text" class="form-control real-time-edit-local-month-' + i + '"> </td> </tr>';
                    }
                    $('#table-score-information').find('tbody').append(htmlTable);
                    $('#show-modal').click();
                }
            }

            function loadEmployees() {

                $.ajax({
                    type: "GET",
                    url: "{{ route('advance-salary.employee') }}",
                }).done(function(data) {
                    var html_option = '';

                    html_option = '<option value="">--Chọn nhân viên--</option>';
                    data.forEach(function(item, index) {
                        html_option += '<option value="' + item.id + '">' + item.name +
                            '</option>';
                    });
                    $('#employee').html(html_option);

                })
            };

            $('#submit').click(function (){
                let startDate =  $('#start_date').val();
                let endDate =  $('#end_date').val();
                let applyFromDate =  $('#apply_from_date').val();
                $('#start_date').val(startDate.split("/").reverse().join("-"));
                $('#end_date').val(endDate.split("/").reverse().join("-"));
                $('#apply_from_date').val(applyFromDate.split("/").reverse().join("-"));

                $('#evaluate').val($('.ck-content').html());

            });

            $('#update-score-information').click(function (){
                $('.review-table-custom').find('tbody').empty();

                let endDate = $('#end_date').val();
                let startDate = $('#start_date').val();

                let listStartDate = startDate.split('/');
                let listEndDate = endDate.split('/');

                let startMonth = parseInt(listStartDate[1]);
                let endMonth = parseInt(listEndDate[1]);

                let html ='';
                let count = 0;
                let totalTargets = Number(0);
                let totalRealTimeOutsource = 0;
                let totalRealTimeEditOutsource = 0;
                let totalRealTimeLocal = 0;
                let totalRealTimeEditLocal = 0;
                let totalScoreInformation = 0;
                for(var i = startMonth; i <= endMonth ; i++){

                    let total = Number((Number($('.real-time-edit-outsource-month-' + i).val()) + Number($('.real-time-edit-local-month-' + i).val()))*1.1);

                    html += '<tr class="field-wrapper">' +
                        '<td class="text-center d-flex">Tháng ' + '<input class="edit-input" type="number" name="month[]" value="' + i + '"></td>' +
                        '<td class="text-right"><input class="edit-input" type="number" data-type="update-column" data-total="total-targets" name="score-targets[]" value="' + $('.targets-month-' + i).val() + '"></td>' +
                        '<td class="text-right"><input class="edit-input" type="number" data-type="update-column" data-total="total-real-time-outsource" name="real-time-outsource[]" value="' + $('.real-time-outsource-month-' + i).val() + '"></td>' +
                        '<td class="text-right"><input class="edit-input" type="number" data-type="need-update" data-total="total-real-time-edit-outsource" name="real-time-edit-outsource[]" value="' + $('.real-time-edit-outsource-month-' + i).val() + '"></td>' +
                        '<td class="text-right"><input class="edit-input" type="number" data-type="update-column" data-total="total-real-time-local" name="real-time-local[]" value="' + $('.real-time-local-month-' + i).val() + '"></td>' +
                        '<td class="text-right"><input class="edit-input" type="number" data-total="total-real-time-edit-local" data-type="need-update" name="real-time-edit-local[]" value="' + $('.real-time-edit-local-month-' + i).val() + '"></td>' +
                        '<td class="text-right"><input readonly class="edit-input total-time" type="number" data-type="total-time" name="total-time[]" value="' + total.toFixed(2) + '"></td>' +
                        '</tr>';

                    totalTargets += Number($('.targets-month-' + i).val());
                    totalRealTimeOutsource += Number($('.real-time-outsource-month-' + i).val());
                    totalRealTimeEditOutsource += Number($('.real-time-edit-outsource-month-' + i).val());
                    totalRealTimeLocal += Number($('.real-time-local-month-' + i).val());
                    totalRealTimeEditLocal += Number($('.real-time-edit-local-month-' + i).val());
                    totalScoreInformation += total;
                    count +=1 ;
                }

                html += '<tr class="average-wrapper">' +
                    '<td><strong>Trung bình</strong></td>' +
                    '<td class="text-right"><strong><input class="edit-input total-targets" type="number" name="total-targets" value="' + (totalTargets/count).toFixed(2) + '"></strong></td>' +
                    '<td class="text-right"><strong><input class="edit-input total-real-time-outsource" type="number" name="total-real-time-outsource" value="' + (totalRealTimeOutsource/count).toFixed(2) +'"></strong></td>' +
                    '<td class="text-right"><strong><input class="edit-input total-real-time-edit-outsource" type="number" name="total-real-time-edit-outsource" value="' + (totalRealTimeEditOutsource/count).toFixed(2) +'"></strong></td>' +
                    '<td class="text-right"><strong><input readonly class="edit-input total-real-time-local" type="number" name="total-real-time-local" value="' + (totalRealTimeLocal/count).toFixed(2) +'"></strong></td>' +
                    '<td class="text-right"><strong><input readonly class="edit-input total-real-time-edit-local" type="number" name="total-real-time-edit-local" value="' + (totalRealTimeEditLocal/count).toFixed(2) +'"></strong></td>' +
                    '<td class="text-right"><strong><input readonly class="edit-input total-score-information" type="number" name="total-score-information" value="' + (totalScoreInformation/count).toFixed(2) +'"></strong></td>' +
                    '</tr>'

                $('.review-table-custom').find('tbody').append(html);
                $('.close-button').click();
            });

            $('.review-table-custom').on('change', 'input[data-type="need-update"].edit-input', function() {
                calculateTotal(this);
                calculateAverage(this);
            })

            $('.review-table-custom').on('change', 'input[data-type="update-column"].edit-input', function() {
                updateColumn(this);
            });

            function calculateTotal(element){
                let parentWrapper = $(element).closest('.field-wrapper');
                let listInputUpdate = parentWrapper.find('input[data-type="need-update"]');
                let sumTime = 0;
                $.each(listInputUpdate,function (index,inputElement) {
                    sumTime += Number($(inputElement).val());
                })

                parentWrapper.find('input[data-type="total-time"]').val((sumTime*1.1).toFixed(2));
            }

            function calculateAverage(element){
                updateColumn(element);

                let listTotalTime = $('.total-time');
                let sumTotalTime = 0;
                $.each(listTotalTime,function (index,inputElement){
                    sumTotalTime += Number($(inputElement).val());
                });

                $('.total-score-information').val((sumTotalTime/(listTotalTime.length)).toFixed(2));
            }

            function updateColumn(element){
                let listInputUpdate = $('input[data-total="' + $(element).attr('data-total') + '"]');
                let sumTime = 0;
                $.each(listInputUpdate,function (index,inputElement){
                    sumTime += Number($(inputElement).val());
                });

                $('.' + $(element).attr('data-total')).val((sumTime/(listInputUpdate.length)).toFixed(2));
            }
        });
    </script>
@endsection

@section('content')
    <style>
        .custom-control-lg.custom-switch{
            top: 8px;
        }
    </style>
    @include('sweetalert::alert')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Thêm nhật review lương nhân viên
                </h1>
            </div>
            <a href="{{ url('/admin/manage-review/index') }}" style="text-decoration: revert">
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
            <form style="width: 100%" action="{{ route('manage-review.store') }}" method="post">
                @csrf
                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Đối tượng</label>
                        <select name="employee_id" class="form-control" tabindex="3" required
                                value="{{ old('employee_id') }}" id="employee">
                            <option value="">--Đối tượng--</option>
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>

                    <div class="w-100"></div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày bắt đầu đánh giá</label>
                        <input autocomplete="off" type="text" class="form-control" id="start_date" tabindex="1" name="start_date" required
                               placeholder="dd/mm/yyyy"
                            value="{{ old('start_date') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <div id="emailHelp" class="form-text">
                                @if (is_object($errors) && $errors->has('start_date'))
                                    <span style="color: red">
                                        <strong>{{ $errors->first('start_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày kết thúc đánh giá</label>
                        <input autocomplete="off" type="text" class="form-control" id="end_date" tabindex="1" name="end_date" required
                               placeholder="dd/mm/yyyy"
                               value="{{ old('end_date') }}" aria-describedby="emailHelp">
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

                    <div class="mb-3 col-lg-12">
                        <table class="review-table-custom">
                            <thead>
                                <tr>
                                    <th rowspan="2">Tháng làm việc</th>
                                    <th rowspan="2">Chỉ tiêu cần đạt trong kỳ</th>
                                    <th colspan="2">
                                        Dự án Outsourcing
                                    </th>
                                    <th colspan="2">
                                        Dự án trong nước
                                    </th>
                                    <th rowspan="2">Tổng thời gian được duyệt và điều chỉnh (R=O2+L2)*1.1</th>
                                </tr>
                                <tr>
                                    <th>Thời gian ghi nhận thực tế</th>
                                    <th>Thời gian điều chỉnh</th>
                                    <th>Thời gian ghi nhận thực tế</th>
                                    <th>Thời gian điều chỉnh</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>

                    <div class="mb-3 col-lg-12">
                        <label for="exampleInputEmail1" class="form-label">Đánh giá của ban quản trị</label>
                        <div id="editor"></div>
                        <input type="hidden" name="evaluate" value="" id="evaluate">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Mục tiêu (TB giờ/tháng)</label>
                        <input type="text" tabindex="1" class="form-control" name="targets" required
                               value="{{ old('targets') }}" aria-describedby="emailHelp" id="targets">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('targets')
                                {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Mức lương sau đánh giá</label>
                        <input type="text" tabindex="1" class="form-control" name="salary" required
                               value="{{ old('salary') }}" aria-describedby="emailHelp" id="salary">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('salary')
                                {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày áp dụng mức lương mới</label>
                        <input autocomplete="off" type="text" class="form-control" id="apply_from_date" tabindex="1" name="apply_from_date" required
                               placeholder="dd/mm/yyyy"
                               value="{{ old('apply_from_date') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <div id="emailHelp" class="form-text">
                                @if (is_object($errors) && $errors->has('apply_from_date'))
                                    <span style="color: red">
                                        <strong>{{ $errors->first('apply_from_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Thưởng kết quả</label>
                        <input type="text" tabindex="1" class="form-control" name="reward" required
                               value="{{ old('reward') }}" aria-describedby="emailHelp" id="reward">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('reward')
                                {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="management_allowance" class="form-label">Trợ cấp quản lý (VNĐ)</label>
                        <input type="text"  class="form-control" name="management_allowance" required value="" id="management_allowance">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="average_annual_salary" class="form-label">Lương trung bình năm (VNĐ)</label>
                        <input type="text"  class="form-control" name="average_annual_salary" required value="" id="average_annual_salary">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="total_annual_leave" class="form-label">Số ngày nghỉ phép trong năm</label>
                        <input type="text"  class="form-control" name="total_annual_leave" required value="" id="total_annual_leave">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tham gia quản lý dự án</label>
                        <div class="custom-control custom-switch custom-control-lg mb-2">
                            <input type="checkbox" id="is_project_manager" class="custom-control-input" name="is_project_manager">
                            <label class="custom-control-label" for="is_project_manager"></label>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <button id="submit" type="submit" tabindex="10" class="btn btn-primary ">Submit</button>
                    </div>
                </div>
            </form>

        </div>

    </div>
    <!-- END Page Content -->

    <button type="button" class="btn btn-primary d-none" id="show-modal" data-toggle="modal" data-target="#exampleModal" data-whatever="@mdo">Open modal for @mdo</button>

    <div class="modal fade bd-example-modal-lg" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="qlns modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Thông tin đánh giá</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered" id="table-score-information">
                       <thead>
                           <tr>
                               <th class="">Tháng làm việc</th>
                               <th class="">Chỉ tiêu cần đạt(H)</th>
                               <th class="">Thời gian ghi nhận thực tế (Outsoursing) (H)</th>
                               <th class="">Thời gian Thời gian được duyệt và điều chỉnh (Outsoursing) (H)</th>
                               <th class="">Thời gian ghi nhận thực tế (Dự án trong nước) (H)</th>
                               <th class="">Thời gian ghi nhận thực tế (Dự án trong nước) (H)</th>
                           </tr>
                       </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary close-button" data-dismiss="modal">Đóng</button>
                    <button type="button" class="btn btn-primary" id="update-score-information">Cập nhật</button>
                </div>
            </div>
        </div>
    </div>
@endsection


