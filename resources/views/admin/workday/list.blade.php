@extends('layouts.backend')

@section('css_before')
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">;
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">;
@endsection
@section('js_after')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
    <script type="text/javascript">
        window.onload = function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        }
    </script>
    <script type="text/javascript">
        $(document).ready(function () {
            var checkboxAll = $('#selectAll');
            var checkboxItem = $('input[name="options[]"]')
            var checkboxSubmit = $('.btn-check-submit');

            $('#start-day').datepicker({
                dateFormat: "dd/mm/yy",
                autoclose: true,
                keyboardNavigation: false,
                todayHighlight: true,
                changeMonth: true,
                changeYear: true
            });
            $('#start-day').keydown(false);


            // checkbox all checked
            checkboxAll.change(function () {
                var isCheckedAll = $(this).prop('checked');
                checkboxItem.prop('checked', isCheckedAll);
                renderCheckAllSubmitBtn();
            });

            // checkbox item checked
            checkboxItem.change(function () {
                var isCheckedAll = checkboxItem.length === $('input[name="options[]"]:checked').length
                checkboxAll.prop('checked', isCheckedAll);
                renderCheckAllSubmitBtn();
            })

            // render check all submit changed
            function renderCheckAllSubmitBtn() {
                var checkedCount = $('input[name="options[]"]:checked').length;

                if (checkedCount > 0) {
                    checkboxSubmit.removeClass('disabled');
                } else {
                    checkboxSubmit.addClass('disabled');
                }
            }

            // checkbox all delete
            $('#checkboxDelete').click(function (event) {
                event.preventDefault();
                swal({
                    title: `Bạn có chắc chắn muốn xóa bản ghi?`,
                    text: "Nếu bạn xóa, nó sẽ biến mất.",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                    .then((willDelete) => {
                        if (willDelete) {
                            var allids = [];
                            $('input[name="options[]"]:checked').each(function () {
                                allids.push($(this).val());
                            })

                            console.log(allids);
                            $.ajax({
                                type: "GET",
                                url: "{{ route('delete.workday') }}",
                                data: {
                                    options: allids,
                                },
                                success: function (response) {
                                    location.reload(alert(response));
                                }
                            })
                        }
                    });

            })

            // confirm delete
            $('.submit_delete').click(function (event) {
                var form = $(this).closest("form");
                event.preventDefault();
                swal({
                    title: `Bạn có chắc chắn muốn xóa bản ghi?`,
                    text: "Nếu bạn xóa, nó sẽ biến mất.",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                    .then((willDelete) => {
                        if (willDelete) {
                            form.submit();
                        }
                    });
            })

            $('#auto-generate').click(function () {
                $('#show-popup').click();
            })

            $('#btn-export-data').click(function () {
                let startMonth = $('#export-start-month').val();
                let exportYear = $('#export-year').val();
                let endMonth = $('#export-end-month').val();
                let startDay = $('#start-day').val();
                startDay = startDay.split("/").reverse().join("-");
                let checkValidate = true;
                let title = '';
                let text = '';

                if (startMonth === '' || endMonth === '' || exportYear === '' || startDay === '') {
                    checkValidate = false;
                    title = 'Bạn nhập thiếu dữ liệu.';
                    text = 'Vui lòng điền đầy đủ thông tin.';
                }
                console.log(startDay);
                let day = new Date(startDay);
                console.log(day);

                if (day.getDay() !== 6) {
                    checkValidate = false;
                    title = 'Ngày bạn chọn không phải thứ 7.';
                    text = 'Vui lòng điền lại thông tin.';
                }

                if (checkValidate) {
                    $.ajax({
                        type: "GET",
                        url: "{{ route('export.workday') }}",
                        data: {
                            startMonth: startMonth,
                            endMonth: endMonth,
                            year: exportYear,
                            startDay: startDay,
                        },
                        xhrFields: {
                            responseType: 'blob'
                        },
                        success: function (response) {
                            var blob = new Blob([response]);
                            var link = document.createElement('a');
                            link.href = window.URL.createObjectURL(blob);
                            link.download = `so-ngay-cong.xlsx`;
                            link.click();

                        }
                    })
                } else {
                    swal({
                        title: title,
                        text: text,
                        icon: "warning",
                        dangerMode: true,
                    })
                }

            })

            $('#auto-insert').click(function () {
                let startMonth = $('#export-start-month').val();
                let exportYear = $('#export-year').val();
                let endMonth = $('#export-end-month').val();
                let startDay = $('#start-day').val();
                startDay = startDay.split("/").reverse().join("-");
                let checkValidate = true;
                let title = '';
                let text = '';

                if (startMonth === '' || endMonth === '' || exportYear === '' || startDay === '') {
                    checkValidate = false;
                    title = 'Bạn nhập thiếu dữ liệu.';
                    text = 'Vui lòng điền đầy đủ thông tin.';
                }
                let day = new Date(startDay);

                if (day.getDay() !== 6) {
                    checkValidate = false;
                    title = 'Ngày bạn chọn không phải thứ 7.';
                    text = 'Vui lòng điền lại thông tin.';
                }

                if (checkValidate) {
                    $.ajax({
                        type: "GET",
                        url: "{{ route('auto.insert.workday') }}",
                        data: {
                            startMonth: startMonth,
                            endMonth: endMonth,
                            year: exportYear,
                            startDay: startDay,
                        },
                        success: function (response) {
                            $('.close').click();
                            location.reload(alert(response));
                        }
                    })
                } else {
                    swal({
                        title: title,
                        text: text,
                        icon: "warning",
                        dangerMode: true,
                    })
                }

            });

            $('#year').change(function () {
                if ($(this).val() !== '') {
                    $('#export-by-year').removeClass('display');
                } else {
                    $('#export-by-year').addClass('display');
                }
            });

            $('#export-by-year').click(function () {
                let exportYear = $('#year').val();
                $.ajax({
                    type: "GET",
                    url: "{{ route('export.workday.year') }}",
                    data: {
                        year: exportYear,
                    },
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function (response) {
                        var blob = new Blob([response]);
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = `so-ngay-cong-nam-` + exportYear + `.xlsx`;
                        link.click();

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
                    Danh sách ngày công
                </h1>
            </div>
            <h3 style="color: blue; font-size: 15px !important; text-align: center" id="success"></h3>
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Dynamic Table Full -->
        <div class="block block-rounded" style="overflow-x: auto">
            <form action="">
                <div class="block-header">
                    <div class="row">
                        <div class="col-lg-12 col-md-12">
                            <div class="form-search">
                                <form action="{{ route('workday.index') }}" class="tree-most" method="get">
                                    <div class="orderby-wrapper row">
                                        <div class="col-lg-4">
                                            <label for="">Tuần</label>
                                            <select name="week" id="week" class="form-search-select">
                                                <option value="">--Chọn tuần--</option>
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <option value="{{ $i }}"
                                                            @if (app('request')->week == $i) selected="selected" @endif>
                                                        {{ $i }}
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="">Tháng</label>
                                            <select name="month" id="month" class="form-search-select">
                                                <option value="">--Chọn tháng--</option>
                                                @for ($i = 1; $i <= 12; $i++)
                                                    <option value="{{ $i }}"
                                                            @if (app('request')->month == $i) selected="selected" @endif>
                                                        {{ $i }}
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="">Năm</label>
                                            <select name="year" id="year" class="form-search-select">
                                                <option value="">--Chọn năm--</option>
                                                @for ($i = -2; $i <= 2; $i++)
                                                    <option value="{{ Carbon::now()->year + $i }}"
                                                            @if (Carbon::now()->year + $i == app('request')->year) selected="selected" @endif>
                                                        {{ Carbon::now()->year + $i }}
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div class="col-lg-4 form-search-btn">
                                            <button class="btn-primary btn-search ml-2" id="submit">
                                                <i class="fas fa-search"></i>
                                                Tìm kiếm
                                            </button>
                                            <a class="btn-secondary btn-reset ml-2" href="{{ route('workday.index') }}"
                                               id="reset">
                                                <i class="fas fa-sync-alt"></i>
                                                Reset
                                            </a>
                                        </div>
                                        <div class="col-lg-4 form-search-btn">
                                            <a class="btn-primary btn-export ml-2 bg-success" id="auto-generate"
                                               title="Sinh ngày công tự động">
                                                Sinh ngày công tự động
                                            </a>
                                        </div>
                                        <div class="col-lg-4 form-search-btn">
                                            <a class="btn-primary btn-export ml-2 bg-success display"
                                               title="Xuất excel theo năm" id="export-by-year">
                                                Xuất excel theo năm
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 list-add">

                        </div>
                    </div>
                </div>
                <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" style="padding: 0px 20px">
                    @if (request()->input())
                        <h3 style="color: blue; font-size: 15px !important;"> Tổng số ngày: ({{ $count }})</h3>
                    @endif
                </div>
                <div class="block-content block-content-full">
                    <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                    <table class="table table-bordered table-striped table-vcenter ">
                        <thead>
                        <tr>
                            <th style="text-align: center">
                                    <span class="custom-checkbox">
                                        <input type="checkbox" id="selectAll">
                                        <label for="selectAll"></label>
                                    </span>
                            </th>
                            <th style="text-align: center">Tuần</th>
                            <th style="text-align: center">Tháng</th>
                            <th style="text-align: center">Năm</th>
                            <th style="text-align: center">Ngày bắt đầu</th>
                            <th style="text-align: center">Ngày kết thúc</th>
                            <th style="text-align: center">Số ngày</th>
                            <th style="text-align: center" width="10%">
                                <div class="display-center">
                                    <a class="dt-button buttons-copy btn-options btn btn-html5 btn-sm btn-primary list-add-btn"
                                       href="{{ route('workday.create') }}" title="Thêm mới">
                                        <i class="fas fa-plus"></i>
                                    </a>
                                    <a class="dt-button-left btn-options buttons-copy btn btn-html5 btn-sm btn-primary disabled btn-check-submit"
                                       id="checkboxDelete" title="Xóa bản ghi được chọn ">
                                        <i class="fas fa-trash-alt text-danger"></i>
                                    </a>
                                </div>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($workday as $wk)
                            <tr id="sid{{ $wk->id }}">
                                <td style="text-align: center">
                                        <span class="custom-checkbox">
                                            <input type="checkbox" name="options[]" value="{{ $wk->id }}">
                                            <label for="checkbox1"></label>
                                        </span>
                                </td>
                                <td style="text-align: center">
                                    <em class="text-muted">{{ $wk->week }} </em>
                                </td>

                                <td style="text-align: center">
                                    <em class="text-muted">{{ $wk->month }} </em>
                                </td>
                                <td style="text-align: center">
                                    <em class="text-muted">{{ $wk->year }} </em>
                                </td>
                                <td style="text-align: center">
                                    <em class="text-muted">{{ date('d/m/Y', strtotime($wk->applicable_date)) }} </em>
                                </td>
                                <td style="text-align: center">
                                    <em class="text-muted">{{ date('d/m/Y', strtotime($wk->end_date)) }} </em>
                                </td>

                                <td style="text-align: center">
                                    <em class="text-muted">{{ $wk->number_day }} </em>
                                </td>

                                <td style="text-align: center">
                                    <div class="display-center">
                                        <a class="dt-button buttons-copy btn btn-html5 btn-options btn-sm btn-primary"
                                           title="Sửa" href="{{ route('workday.edit', $wk->id) }}">
                                            <i class="fas fa-edit " style="font-size: 14px"></i>
                                        </a>
                                        <form action="{{ route('workday.destroy', $wk->id) }}" method="post">
                                            @csrf
                                            @method("DELETE")
                                            <button
                                                class="dt-button buttons-copy btn btn-html5 btn-options btn-sm btn-primary submit_delete submit_delete"
                                                title="Xóa" type="submit">
                                                <i class="fas fa-trash-alt text-danger"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    {{ $workday->appends(request()->query())->links() }}
                </div>
            </form>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->


    <button type="button" class="btn btn-primary display" data-toggle="modal" data-target="#add-holiday"
            id="show-popup"></button>

    <!-- Modal create category -->
    <div class="modal fade" id="add-holiday" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

        <div class="modal-dialog nomal">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Thêm ngày</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>

                </div>
                <div class="alert alert-danger print-error-msg" style="display:none">
                    <ul></ul>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="">Từ Tháng</label>
                                        <select required name="export-start-month" id="export-start-month"
                                                class="form-search-select">
                                            <option value="">--Chọn tháng--</option>
                                            @for ($i = 1; $i <= 12; $i++)
                                                <option value="{{ $i }}"
                                                        @if (app('request')->month == $i) selected="selected" @endif>
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="">Năm</label>
                                        <select name="export-year" id="export-year" class="form-search-select">
                                            <option value="">--Chọn năm--</option>
                                            @for ($i = -2; $i <= 2; $i++)
                                                <option value="{{ Carbon::now()->year + $i }}"
                                                        @if (Carbon::now()->year + $i == app('request')->year) selected="selected" @endif>
                                                    {{ Carbon::now()->year + $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="">Đến Tháng</label>
                                        <select name="export-end-month" id="export-end-month"
                                                class="form-search-select">
                                            <option value="">--Chọn tháng--</option>
                                            @for ($i = 1; $i <= 12; $i++)
                                                <option value="{{ $i }}"
                                                        @if (app('request')->month == $i) selected="selected" @endif>
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="">Ngày thứ 7 đầu tiên được nghỉ</label>
                                        <input type="text" id="start-day" required
                                               class="form-control input-holiday applicable_date"
                                               placeholder="dd/mm/yyyy"
                                               name="start-day">
                                        <small id="applicabledate_error" class="form-text text-danger "></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary "
                            data-bs-dismiss="modal">Đóng
                    </button>
                    <button type="button" class="btn btn-primary" id="btn-export-data">Xuất File Excel</button>
                    <button type="button" class="btn btn-primary" id="auto-insert">Tạo Tự Động</button>
                </div>
            </div>
        </div>
    </div>
@endsection
