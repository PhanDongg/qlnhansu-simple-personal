@extends('layouts.backend')

@section('css_before')
@endsection

@section('js_after')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
    <script type="text/javascript">
        var checkboxAll = $('#selectAll');
        var checkboxItem = $('input[name="options[]"]')
        var checkboxSubmit = $('.btn-check-submit');
        var selectYear = $('#year');

        selectYear.change(function () {
            var exportLeaveDiary = $('#export_leave_diary');
            if ($(this).val() !== '') {
                exportLeaveDiary.removeClass('display');
            } else {
                exportLeaveDiary.addClass('display');
            }
        });

        $('#export_leave_diary').click(function (e) {
            var year = $('#year').val();
            let _url = "/admin/export-leave-diary/" + year;
            window.open(_url, '_blank');
        })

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
                            url: "{{ route('delete.employee') }}",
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

        function loadEmployees() {
            $.ajax({
                type: "GET",
                url: "{{ route('diary-work-at-home.employee') }}",
                data: {},
            }).done(function (data) {
                var html_option = '';
                if (!data) {
                    html_option = '<option value="">--Chọn nhân viên--</option>';
                } else {
                    data.forEach(function (item, index) {
                        html_option += '<option value="' + item.id + '">' + item.name +
                            '</option>';
                    });
                    $('#employee').html(html_option);
                }
            })
        };

        loadEmployees()

        $('#export').click(function (e) {
            console.log('test');
            e.preventDefault();
            let _url = "{{ url('/admin/export-employee') }}";
            window.open(_url, '_blank');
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
                    Danh sách nhân viên
                </h1>
            </div>
        </div>
    </div>
    <!-- END Hero -->
    <!-- Page Content -->
    <div class="content">
        <!-- Dynamic Table Full -->
        <div class="block block-rounded" style="overflow-x: auto">
            <div class="block-header">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="form-search">
                            <form action="{{ route('employee.index') }}" class="tree-most" method="get">
                                <div class="orderby-wrapper row">

                                    <div class="col-lg-4">
                                        <label for="">Tên nhân viên:</label>
                                        <input type="text" class="orderby form-search-input" id="name"
                                               value="{{ old('name', request()->name) }}" name="name"
                                               placeholder="Nhập tên">
                                    </div>
                                    <div class="col-lg-4">
                                        <label for="">Trạng thái:</label>
                                        <?php echo Helper::renderStatusEmployee('status', app('request')->status, '', 'orderby form-search-select', 0); ?>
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

                                    <div class="col-lg-4 form-search-btn">
                                        <button class="btn-primary btn-search ml-2" id="submit"><i
                                                class="fas fa-search"></i>
                                            Tìm kiếm
                                        </button>
                                        <a class="btn-secondary btn-reset ml-2" href="{{ route('employee.index') }}"
                                           id="reset">
                                            <i class="fas fa-sync-alt"></i>
                                            Đặt lại
                                        </a>
                                    </div>

                                    <div class="col-lg-4 form-search-btn">
                                        <a class="btn-primary btn-export ml-2 bg-success" id="export"><i
                                                class="fas fa-search"></i>
                                            Xuất excel
                                        </a>
                                    </div>

                                    <div class="col-lg-4 form-search-btn">
                                        <a class="btn-primary btn-export ml-2 bg-success display"
                                           id="export_leave_diary"><i
                                                class="fas fa-search"></i>
                                            Xuất excel nhật ký nghỉ phép theo năm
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
            <div class="block-content ">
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
                        <th width="200px">Họ tên</th>
                        <th>Số điện thoại</th>
                        <th>Email</th>
                        <th>Ngày sinh</th>
                        <th>Giới tính</th>
                        <th style="width: 100px">Chức vụ</th>
                        <th style="text-align: center" width="120px">Loại nhân viên</th>
                        <th style="text-align: center" width="120px">Rate Time</th>
                        <th>Trạng thái</th>
                        <th style="text-align: center" width="100px">
                            <div class="display-center">
                                <a class="dt-button buttons-copy btn-options btn list-add-btn btn-html5 btn-sm btn-primary"
                                   href="{{ route('employee.create') }}" title="Thêm mới">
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
                    @foreach ($listsStaff as $ls)
                        <tr>
                            <td style="text-align: center">
                                    <span class="custom-checkbox">
                                        <input type="checkbox" name="options[]" value="{{ $ls->id }}">
                                        <label for="checkbox1"></label>
                                    </span>
                            </td>
                            <td class="">
                                {{ $ls->name }}
                            </td>
                            <td>
                                {{ $ls->phone }}
                            </td>
                            <td>
                                {{ $ls->email }}
                            </td>
                            <td>
                                {{ date('d/m/Y', strtotime($ls->date_of_birth)) }}
                            </td>
                            <td>
                                {{ $ls->sex }}
                            </td>
                            <td>
                                {{ $ls->position }}
                            </td>
                            <td>
                                {{ $ls->type_of_employee }}
                            </td>
                            <td>
                                {{ $ls->employee_rate_time }}
                            </td>
                            <td>
                                {{ $ls->status }}
                            </td>
                           
                            <td style="text-align: center">
                                <div class="display-center">
                                    <a class="dt-button buttons-copy btn btn-html5 btn-options btn-sm btn-primary"
                                       title="Sửa" href="{{ route('employee.edit', $ls->id) }}">
                                        <i class="fas fa-edit " style="font-size: 14px"></i>
                                    </a>
                                    <form action="{{ route('employee.destroy', $ls->id) }}" method="post">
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
                {{ $listsStaff->appends(request()->query())->links() }}
            </div>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
