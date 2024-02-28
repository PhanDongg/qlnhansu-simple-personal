@extends('layouts.backend')

@section('css_before')
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">;
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">;
@endsection
@section('js_after')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            var checkboxAll = $('#selectAll');
            var checkboxItem = $('input[name="options[]"]')
            var checkboxSubmit = $('.btn-check-submit');


            // checkbox all checked
            checkboxAll.change(function() {
                var isCheckedAll = $(this).prop('checked');
                checkboxItem.prop('checked', isCheckedAll);
                renderCheckAllSubmitBtn();
            });

            // checkbox item checked
            checkboxItem.change(function() {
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
                                url: "{{ route('delete.timekeep') }}",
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

            // confirm delete
            $('.submit_delete').click(function(event) {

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

            $('#export').click(function (event){
                var form = $(this).closest("form");
                var url = '{{ route("timekeep.export") }}';
                form.attr('action', url);
                form.attr('method', 'POST');
                form.submit();
            });

            $('#submit').click(function (event){
                var form = $(this).closest("form");
                var url = '{{ route("timekeep.index") }}';
                form.attr('action', url);
                form.attr('method', 'GET');
                form.submit();
            });

        });
    </script>
@endsection

@section('content')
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
                    Danh sách nghỉ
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
                            <form action="{{ route('timekeep.index') }}" class="tree-most" method="get">
                                @csrf
                                <div class="orderby-wrapper row">
                                    <div class="col-lg-4">
                                        <label for="">Nhân viên</label>
                                        <?php echo Helper::renderSelectEmployee('name', $employee, app('request')->name, '', 'orderby form-search-select', 0); ?>
                                    </div>
                                    <div class="col-lg-4">
                                        <label for="">Tháng</label>
                                        <select name="month" class="form-search-select" id="thang">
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
                                    <div class="col-lg-8 form-search-btn">
                                        <button class="btn-primary btn-search col-lg-3" id="submit"><i
                                                class="fas fa-search"></i>
                                            Tìm kiếm
                                        </button>
                                        <a class="btn-secondary btn-reset col-lg-3" href="{{ route('timekeep.index') }}"
                                            id="reset">
                                            <i class="fas fa-sync-alt"></i>
                                            Reset
                                        </a>
                                        <button class="btn-primary bg-success btn-reset col-lg-3" id="export">
                                            <i class="fas si si-printer"></i>
                                            Xuất file excel
                                        </button>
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
                    <h3 style="color: blue; font-size: 15px !important;"> Tổng số ngày nghỉ: ({{ $count }})</h3>
                @endif
            </div>
            <div class="block-content ">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table class="table table-bordered table-striped table-vcenter ">
                    <thead>
                        <tr>
                            <th style="text-align: center; align-items: center;">
                                <span class="custom-checkbox">
                                    <input type="checkbox" id="selectAll">
                                    <label for="selectAll"></label>
                                </span>
                            </th>
                            <th>Họ tên</th>
                            <th>Thời gian nghỉ</th>
                            <th>Số ngày nghỉ</th>
                            <th>Chế độ thai sản</th>
                            <th>Lí do nghỉ</th>
                            <th style="width: 100px; text-align: center">
                                <div class="display-center">
                                    <a class="dt-button buttons-copy btn btn-options btn-html5 btn-sm btn-primary"
                                        href="{{ route('timekeep.create') }}" title="Thêm mới">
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
                        @foreach ($timekeeps as $tk)
                            <tr>
                                <td class="text-center">
                                    <span class="custom-checkbox">
                                        <input type="checkbox" name="options[]" value="{{ $tk->id }}">
                                        <label for="checkbox1"></label>
                                    </span>
                                </td>
                                <td class="">
                                    {{ $tk->employee->name }}
                                </td>
                                <td>
                                    {{ date('d/m/Y', strtotime($tk->break_time)) }}
                                </td>
                                <td>
                                    {{ $tk->number_days_off }}
                                </td>
                                <td>
                                    {{ $tk->maternity }}
                                </td>
                                <td>
                                    {{ $tk->reason_for_leave }}
                                </td>

                                <td style="text-align: center">
                                    <div class="display-center">
                                        <a class="dt-button buttons-copy btn btn-html5 btn-options btn-sm btn-primary"
                                            title="Sửa" href="{{ route('timekeep.edit', $tk->id) }}">
                                            <i class="fas fa-edit " style="font-size: 14px"></i>
                                        </a>
                                        <form action="{{ route('timekeep.destroy', $tk->id) }}" method="post">
                                            @csrf
                                            @method("DELETE")
                                            <button
                                                class="dt-button buttons-copy btn btn-html5 btn-options btn-sm btn-primary submit_delete"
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
                {{ $timekeeps->appends(request()->query())->links() }}
            </div>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
