@extends('layouts.backend')

@section('css_before')
    <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">;
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">;
@endsection
@section('js_after')
    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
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
            // checkbox all articles
            $('#checkboxArticles').click(function() {

                var allids = [];
                $('input[name="options[]"]:checked').each(function() {
                    allids.push($(this).val());
                })

                $.ajax({
                    type: "GET",
                    url: "{{ route('checkArticles') }}",
                    data: {
                        options: allids,
                    },
                    success: function(response) {
                        location.reload(alert(response));
                    }
                }).done(function(data) {

                })
            })

            // checkbox all email
            $('#checkboxAllEmail').click(function() {

                var allids = [];
                $('input[name="options[]"]:checked').each(function() {
                    allids.push($(this).val());
                })

                $('.loading-noti').addClass('display-b');

                $.ajax({
                    type: "GET",
                    url: "{{ route('sendmailall') }}",
                    data: {
                        options: allids,
                    },
                    success: function(response) {
                        if (response) {
                            $('.loading-noti').removeClass('display-b');
                        }
                        location.reload(alert(response));
                    }
                })

                // console.log($('input[name="options[]"]:checked').length);
                console.log(allids);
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

                            console.log(allids);
                            $.ajax({
                                type: "GET",
                                url: "{{ route('checkDelete') }}",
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

            // toggle button change
            $('.toggle-class').change(function() {
                var status = $(this).prop('checked') == true ? 1 : 0;
                var salary_id = $(this).data('id');

                $.ajax({
                    type: "GET",
                    url: "{{ route('change.status') }}",
                    data: {
                        status: status,
                        salary_id: salary_id,
                    },
                    success: function(response) {
                        location.reload(alert(response));
                    }
                })
                console.log(status);
            });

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

            // check btn search submit
            $('.btn-search').click(function() {
                var month = $('#month').val();
                var year = $('#year').val();
                if (month != '' && year != '') {
                    $('.btn-export').addClass('display');
                }
            })

            // check value search
            var month = $('#month').val();
            var year = $('#year').val();
            console.log('search', month, year);
            if (month != '' && year != '') {
                $('.btn-export').removeClass('display');
            }

            // export salary
            $('.btn-export').click(function() {
                var month = $('#month').val();
                var year = $('#year').val();
                var status = $('.search-status').val();
                if (month != '' && year != '') {
                    $.ajax({
                        type: "GET",
                        url: "{{ route('export.salary') }}",
                        data: {
                            month: month,
                            year: year,
                            status: status,
                        },
                        xhrFields: {
                            responseType: 'blob'
                        },
                        success: function(response) {
                            var blob = new Blob([response]);
                            var link = document.createElement('a');
                            link.href = window.URL.createObjectURL(blob);
                            link.download = `Danh-sach-luong-thang-${+ month}-${+ year}.xlsx`;
                            link.click();
                        }
                    })
                }
            })

        });
    </script>
@endsection

@section('content')
    <!-- Hero -->
    <?php
    use Carbon\Carbon;
    use App\Helpers\Helper;
    ?>
    @include('sweetalert::alert')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Danh sách lương tháng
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
            <div>
                <div class="block-header">
                    <div class="row">
                        <div class="col-lg-12 col-md-12">
                            <div class="form-search">
                                <form action="{{ route('salary.index') }}" class="tree-most" method="get">
                                    <div class="orderby-wrapper row">
                                        <div class="col-lg-4">
                                            <label for="">Tên nhân viên</label>
                                            <input type="text" class="orderby form-search-input" id="name"
                                                value="{{ old('name', request()->name) }}" name="name"
                                                placeholder="Nhập tên">
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="">Tháng</label>
                                            <select name="month" class="form-search-select" id="month">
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
                                        <div class="col-lg-4">
                                            <label for="">Trạng thái</label>
                                            <?php echo Helper::renderStatusSalary('status', app('request')->status, '', 'orderby search-status form-search-select', 0); ?>
                                        </div>
                                        <div class="col-lg-4 form-search-btn">
                                            <button class="btn-primary btn-search ml-2" id="submit">
                                                <i class="fas fa-search"></i> Tìm kiếm
                                            </button>
                                            <a class="btn-secondary btn-reset ml-2" href="{{ route('salary.index') }}">
                                                <i class="fas fa-sync-alt"></i>
                                                Đặt lại
                                            </a>
                                        </div>
                                        <div class="col-lg-4 form-search-btn">

                                            <a class="btn-primary btn-export display ml-2 bg-success" title="Xuất excel">
                                                Xuất Excel
                                            </a>
                                            <div>
                                                <div class="form-feature">
                                                    <a class="dt-button-left list-add-btn buttons-copy btn btn-html5 btn-sm btn-primary disabled btn-check-submit"
                                                        id="checkboxDelete" title="Xóa">
                                                        <i class="fas fa-trash-alt text-danger"></i>
                                                    </a>
                                                    <a class="dt-button-left list-add-btn buttons-copy btn btn-html5 btn-sm btn-primary disabled btn-check-submit"
                                                        id="checkboxArticles" title="Duyệt">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                    <a class="dt-button buttons-copy list-add-btn btn btn-html5 btn-sm btn-primary disabled btn-check-submit"
                                                        id="checkboxAllEmail" title="Gửi mail">
                                                        <i class="fas fa-envelope"></i>
                                                    </a>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="loading-noti text-primary">
                        <i class="fas fa-spinner text-primary loading-icon"></i> Đang gửi mail...
                    </div>
                </div>
                <div class="block-content block-content-full">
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
                                {{-- <th class="text-center">#</th> --}}
                                <th class="d-none d-sm-table-cell">Nhân viên</th>
                                <th>Tháng</th>
                                <th>Năm</th>
                                <th>Tổng lương</th>
                                <th>Tên chủ tài khoản</th>
                                <th>Số tài khoản</th>
                                <th>Chi nhánh</th>
                                <th style="text-align: center">Trạng thái</th>
                                <th style="text-align: center">Lựa chọn</th>
                                <th style="text-align: center">Xem nhanh</th>
                                <th style="text-align: center">
                                    <a class="dt-button buttons-copy btn btn-html5 list-add-btn btn-sm btn-primary"
                                        href="{{ route('salary.create') }}" title="Thêm mới">
                                        <i class="fas fa-plus"></i>
                                    </a>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($salary as $sal)
                                <tr id="sid{{ $sal->id }}">
                                    <td style="text-align: center">
                                        <span class="custom-checkbox">
                                            <input type="checkbox" name="options[]" value="{{ $sal->id }}">
                                            <label for="checkbox1"></label>
                                        </span>
                                    </td>
                                    {{-- <td class="text-center">{{ $sal->id }}</td> --}}

                                    <td class="">
                                        <em class="text-muted">{{ $sal->employee->name }}</em>
                                    </td>
                                    <td>
                                        <em class="text-muted">{{ $sal->month }} </em>
                                    </td>

                                    <td>
                                        <em class="text-muted">{{ $sal->year }} </em>
                                    </td>
                                    <?php
                                    $data = json_decode($sal->data_salary);
                                    ?>
                                    <td>
                                        <em class="text-muted">
                                            {{ $data->received_salary }}
                                        </em>
                                    </td>
                                    <td>
                                        <em class="text-muted">{{ $sal->employee->account_name }} </em>
                                    </td>
                                    <td>
                                        <em class="text-muted">{{ $sal->employee->account_number }} </em>
                                    </td>
                                    <td>
                                        <em class="text-muted">{{ $sal->employee->branch }} </em>
                                    </td>
                                    <td style="text-align: center">
                                        <input type="checkbox" {{ $sal->status ? 'checked' : '' }} class="toggle-class"
                                            data-id="{{ $sal->id }}" style="width: 40px; height: 32px;"
                                            data-toggle="toggle" title="Trạng thái"
                                            data-on="<i class='fas fa-power-off text-success'></i>"
                                            data-off="<i class='fas fa-power-off text-danger'></i>" />
                                    </td>
                                    <td style="text-align: center">
                                        <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-options btn-primary" title="Sửa"
                                            href="{{ route('salary.edit', $sal->id) }}">
                                            <i class="fas fa-edit " style="font-size: 14px"></i>
                                        </a>
                                        <form action="{{ route('salary.destroy', $sal->id) }}" method="post">
                                            @csrf
                                            <input name="_method" type="hidden" value="DELETE">
                                            <button
                                                class="dt-button buttons-copy btn btn-html5 btn-sm btn-options m-t-5 btn-primary submit_delete"
                                                data-toggle="tooltip" title="Xóa">
                                                <i class="fas fa-trash-alt text-danger"></i>
                                            </button>
                                        </form>
                                        <a href="{{ route('sendmail', $sal->id) }}" style="" title="Gủi mail"
                                            class="dt-button btn-link-mail buttons-copy btn btn-html5 btn-options m-t-5 btn-sendmail-link btn-sm btn-primary">
                                            <i class="fas fa-envelope" style="font-size: 16px"></i>
                                        </a>
                                    </td>
                                    <td style="text-align: center">
                                        <a style="margin-top: 5px" href="{{ URL::to('admin/create/export', $sal->id) }}"
                                            title="Xem nhanh"
                                            class="dt-button buttons-copy btn-link-pdf btn btn-html5 btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                    <td style="text-align: center;">

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $salary->links() }}
                </div>
            </div>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
