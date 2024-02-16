@extends('layouts.backend')

@section('css_before')
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">;
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">;
@endsection
@section('js_after')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            var checkboxAll = $('#selectAll');
            var checkboxItem = $('input[name="options[]"]');
            var checkboxSubmit = $('.btn-check-submit');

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
            });

            // render check all submit changed
            function renderCheckAllSubmitBtn() {
                var checkedCount = $('input[name="options[]"]:checked').length;

                if (checkedCount > 0) {
                    checkboxSubmit.removeClass('disabled');
                } else {
                    checkboxSubmit.addClass('disabled');
                }
            }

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

            // checkbox all delete
            $('#checkboxDelete').click(function(event) {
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
                            $('input[name="options[]"]:checked').each(function() {
                                allids.push($(this).val());
                            })

                            $.ajax({
                                type: "GET",
                                url: "{{ route('employee-performance-weekly.delete') }}",
                                data: {
                                    options: allids,
                                },
                                success: function(response) {
                                    location.reload(alert(response));
                                }
                            })
                        }
                    });

            })

        });
    </script>
@endsection

@section('content')
    <style>
        .custom-checkbox label:before{
            margin-right: 0px;
        }
    </style>
    <?php

    use App\Helpers\Helper;
    use Carbon\Carbon;

    ?>
    @include('sweetalert::alert')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Hiệu quả theo tuần
                </h1>
            </div>
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Info -->

        <!-- END Info -->

        <!-- Dynamic Table Full -->
        <div class="block block-rounded" style="overflow-x: auto">
            <div class="block-header">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="form-search">
                            <form id="form" action="{{ route('employee-performance-weekly.import') }}" class="tree-most" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="orderby-wrapper row">
                                    <div class="col-lg-4 custom-file">
                                        <label class="form-label" for="example-file-input">File Input</label>
                                        <input class="form-control" type="file" id="file-input" name="file" accept=".xlsx">
                                    </div>
                                    <div class="col-lg-4">
                                        <label for="customer-type">Khách Hàng</label>
                                        <select name="customer_type" class="form-search-select" id="customer-type">
                                            <option value="">--Chọn Khách Hàng--</option>
                                            <option value="outsource">Outsource</option>
                                            <option value="product">Product</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-4">
                                        <label for="report-creator">Đối tượng report</label>
                                        <select name="report_creator" class="form-search-select" id="report-creator">
                                            <option value="">--Chọn đối tượng report--</option>
                                            <option value="dev">Dev Report</option>
                                            <option value="customer">Khách hàng chấp nhận</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-4">
                                        <label for="">Năm</label>
                                        <select name="year" class="form-search-select" id="year">
                                            <option value="">--Chọn năm--</option>
                                            @for ($i = -2; $i <= 2; $i++)
                                                <option value="{{ Carbon::now()->year + $i }}">
                                                    {{ Carbon::now()->year + $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-lg-4">
                                        <label for="month">Tháng</label>
                                        <select name="month" class="form-search-select" id="month">
                                            <option value="">--Chọn tháng--</option>
                                            @for ($i = 1; $i <= 12; $i++)
                                                <option value="{{ $i }}">
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>

                                    <div class="col-lg-4">
                                        <label for="week">Tuần</label>
                                        <select name="week" class="form-search-select" id="week">
                                            <option value="">--Chọn tuần--</option>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <option value="{{ $i }}">
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>

                                    <div class="col-lg-4 form-submit-btn mt-1">
                                        <button class="btn-primary btn-search ml-2" id="submit"><i
                                                class="fas fa-search"></i>
                                            Submit
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 mt-2">
                        <div class="form-search">
                            <form id="form" action="{{ route('employee-performance-weekly.index') }}" class="tree-most" method="GET" enctype="multipart/form-data">
                                <div class="orderby-wrapper row">
                                    <div class="col-lg-4">
                                        <label for="report-creator">Nhân Viên</label>
                                        <select name="name" class="form-search-select" id="name">
                                            <option value="">--Name--</option>
                                            @foreach($namesArray as $name)
                                                <option value="{{ $name }}" @if($name==app('request')->name) selected="selected" @endif>{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-4">
                                        <label for="">Năm</label>
                                        <select name="year" class="form-search-select" id="year">
                                            <option value="">--Chọn năm--</option>
                                            @for ($i = -2; $i <= 2; $i++)
                                                <option value="{{ Carbon::now()->year + $i }}"
                                                        @if (Carbon::now()->year + $i == app('request')->year) selected="selected" @endif>
                                                    {{ Carbon::now()->year + $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-lg-4">
                                        <label for="month">Tháng</label>
                                        <select name="month" class="form-search-select" id="month">
                                            <option value="">--Chọn tháng--</option>
                                            @for ($i = 1; $i <= 12; $i++)
                                                <option value="{{ $i }}"
                                                        @if (app('request')->month == $i) selected="selected" @endif
                                                        >
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>

                                    <div class="col-lg-4 mt-1">
                                        <button class="btn-primary btn-search" id="submit"><i
                                                class="fas fa-search"></i>
                                            Tìm kiếm
                                        </button>
                                        <a class="btn-secondary btn-reset ml-2" href="{{ route('employee-performance-weekly.index') }}" id="reset">
                                            <i class="fas fa-sync-alt"></i>
                                            Reset
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="block-content ">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table class="table table-bordered table-striped table-vcenter text-center">
                    <thead>
                    <tr>
                        <th class="vertical-align" rowspan="3" style="text-align: center; align-items: center;">

                            <span class="custom-checkbox mb-1" >
                                <input type="checkbox" id="selectAll">
                                <label for="selectAll"></label>
                            </span>

                            <a class="dt-button-left btn-options buttons-copy btn btn-html5 btn-sm btn-primary disabled btn-check-submit"
                               id="checkboxDelete" title="Xóa bản ghi được chọn ">
                                <i class="fas fa-trash-alt text-danger"></i>
                            </a>
                        </th>
                        <th class="vertical-align" rowspan="3">Họ tên</th>
                        <th colspan="4">Tuần 1</th>
                        <th colspan="4">Tuần 2</th>
                        <th colspan="4">Tuần 3</th>
                        <th colspan="4">Tuần 4</th>
                        <th colspan="4">Tuần 5</th>
                        <th class="vertical-align" rowspan="3">Tháng</th>
                        <th class="vertical-align" rowspan="3">Năm</th>
                        <th class="vertical-align" rowspan="3" style="width: 100px; text-align: center">
                            <div class="display-center">
                                <span>Lựa chọn</span>
                            </div>
                        </th>
                    </tr>
                    <tr>
                        <th colspan="2">Outsource</th>
                        <th colspan="2">Product</th>
                        <th colspan="2">Outsource</th>
                        <th colspan="2">Product</th>
                        <th colspan="2">Outsource</th>
                        <th colspan="2">Product</th>
                        <th colspan="2">Outsource</th>
                        <th colspan="2">Product</th>
                        <th colspan="2">Outsource</th>
                        <th colspan="2">Product</th>
                    </tr>
                    <tr>
                        <th>Report</th>
                        <th>Spent</th>
                        <th>Report</th>
                        <th>Spent</th>
                        <th>Report</th>
                        <th>Spent</th>
                        <th>Report</th>
                        <th>Spent</th>
                        <th>Report</th>
                        <th>Spent</th>
                        <th>Report</th>
                        <th>Spent</th>
                        <th>Report</th>
                        <th>Spent</th>
                        <th>Report</th>
                        <th>Spent</th>
                        <th>Report</th>
                        <th>Spent</th>
                        <th>Report</th>
                        <th>Spent</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($employeePerformanceWeeklyList as $record)
                        <tr>
                            <td style="text-align: center">
                                    <span class="custom-checkbox">
                                        <input type="checkbox" name="options[]" value="{{ $record->id }}">
                                        <label for="checkbox1"></label>
                                    </span>
                            </td>
                            <td>{{ $record->name }}</td>

                            <td>{{ $record->w1_out_reporttime }}</td>
                            <td>{{ $record->w1_out_spenttime }}</td>
                            <td>{{ $record->w1_pro_reporttime }}</td>
                            <td>{{ $record->w1_pro_spenttime }}</td>

                            <td>{{ $record->w2_out_reporttime }}</td>
                            <td>{{ $record->w2_out_spenttime }}</td>
                            <td>{{ $record->w2_pro_reporttime }}</td>
                            <td>{{ $record->w2_pro_spenttime }}</td>

                            <td>{{ $record->w3_out_reporttime }}</td>
                            <td>{{ $record->w3_out_spenttime }}</td>
                            <td>{{ $record->w3_pro_reporttime }}</td>
                            <td>{{ $record->w3_pro_spenttime }}</td>

                            <td>{{ $record->w4_out_reporttime }}</td>
                            <td>{{ $record->w4_out_spenttime }}</td>
                            <td>{{ $record->w4_pro_reporttime }}</td>
                            <td>{{ $record->w4_pro_spenttime }}</td>

                            <td>{{ $record->w5_out_reporttime }}</td>
                            <td>{{ $record->w5_out_spenttime }}</td>
                            <td>{{ $record->w5_pro_reporttime }}</td>
                            <td>{{ $record->w5_pro_spenttime }}</td>

                            <td>{{ $record->month }}</td>
                            <td>{{ $record->year }}</td>

                            <td style="text-align: center">
                                <div class="display-center">
                                    <a class="dt-button buttons-copy btn btn-html5 btn-options btn-sm btn-primary"
                                       title="Sửa" href="{{ route('employee-performance-weekly.edit', $record->id) }}">
                                        <i class="fas fa-edit " style="font-size: 14px"></i>
                                    </a>
                                    <form action="{{ route('employee-performance-weekly.destroy', $record->id) }}" method="post">
                                        @csrf
                                        @method("DELETE")
                                        <button
                                            class="dt-button buttons-copy btn btn-options btn-html5 btn-sm btn-primary submit_delete"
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
                {{ $employeePerformanceWeeklyList->appends(request()->query())->links() }}
            </div>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
