@extends('layouts.backend')
@section('js_after')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            // confirm delete
            $('#submit_delete').click(function(event) {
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
        });
    </script>
@endsection

@section('content')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Nhật ký lương nhân viên
                </h1>
            </div>
            @if (Session::has('success'))
                <h3 style="color: blue; font-size: 15px !important; text-align: center">{{ Session::get('success') }}</h3>
            @endif
            @if (Session::has('errors'))
                <h3 style="color: red; font-size: 15px !important;text-align: center">{{ Session::get('errors') }}</h3>
            @endif
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Dynamic Table Full -->
        <div class="block block-rounded" style="overflow-x: auto">
            <div class="block-header" style="display: flex; justify-content: flex-end">
                <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary" href="{{ route('diary.create') }}">
                    Thêm
                </a>
            </div>
            <div class="block-content block-content-full">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table class="table table-bordered table-striped table-vcenter ">
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th class="d-none d-sm-table-cell">Nhân viên</th>
                            <th>Lương tháng</th>
                            <th>Trợ cấp quản lý</th>
                            <th>Quỹ công đoàn</th>
                            <th>Bảo hiểm</th>
                            <th>Số ngày nghỉ phép</th>
                            <th>Lương trung bình năm trước</th>
                            <th>Ngày áp dụng</th>
                            <th>Ngày kết thúc</th>
                            <th style="text-align: center">Lựa chọn</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($diary as $dry)
                            <tr>
                                <td class="text-center">{{ $dry->id }}</td>
                                <td class="">
                                    <em class="text-muted">{{ $dry->employee->name }}</em>
                                </td>
                                <td class="font-w600">
                                    <em class="text-muted">{{ $dry->month_salary }}</em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $dry->subsidy  }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $dry->union_fund  }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $dry->insurance  }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $dry->number_days_leave  }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $dry->salary_last_year  }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ date('d/m/Y', strtotime($dry->applicable_date )) }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ date('d/m/Y', strtotime($dry->end_date )) }} </em>
                                </td>
                                <td style="text-align: center">
                                    <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                                        href="{{ route('diary.edit', $dry->id) }}">
                                        Sửa
                                    </a>
                                    <form action="{{ route('diary.destroy', $dry->id) }}" method="post">
                                        @csrf
                                        @method("DELETE")
                                        <button style="margin-top: 5px" type="submit" id="submit_delete"
                                            class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary">
                                            Xóa
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
