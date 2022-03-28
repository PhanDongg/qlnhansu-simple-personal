@extends('layouts.backend')

@section('css_before')
    <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
    <style>
        .custom-checkbox {
            position: relative;
        }

        .custom-checkbox input[type="checkbox"] {
            opacity: 0;
            position: absolute;
            margin: 5px 0 0 3px;
            z-index: 9;
        }

        .custom-checkbox label:before {
            width: 18px;
            height: 18px;
        }

        .custom-checkbox label:before {
            content: '';
            margin-right: 10px;
            display: inline-block;
            vertical-align: text-top;
            background: white;
            border: 1px solid #bbb;
            border-radius: 2px;
            box-sizing: border-box;
            z-index: 2;
        }

        .custom-checkbox input[type="checkbox"]:checked+label:after {
            content: '';
            position: absolute;
            left: 6px;
            top: 3px;
            width: 6px;
            height: 11px;
            border: solid #000;
            border-width: 0 3px 3px 0;
            transform: inherit;
            z-index: 3;
            transform: rotateZ(45deg);
        }

        .custom-checkbox input[type="checkbox"]:checked+label:before {
            border-color: #03A9F4;
            background: #03A9F4;
        }

        .custom-checkbox input[type="checkbox"]:checked+label:after {
            border-color: #fff;
        }

        .custom-checkbox input[type="checkbox"]:disabled+label:before {
            color: #b8b8b8;
            cursor: auto;
            box-shadow: none;
            background: #ddd;
        }

        .toggle.btn {
            width: 40px !important;
            min-width: 0px !important;
            border: 1px solid #5179d6 !important;
        }

        .toggle-on {
            padding:6px 0px !important;
        }
        .toggle-off {
            padding:6px 0px !important;
        }

        .btn-link-mail {
            width: 40px !important;
        }
    </style>
@endsection
@section('js_after')
    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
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

            // checkbox all email
            $('#checkboxAllEmail').click(function() {

                var allids = [];
                $('input[name="options[]"]:checked').each(function() {
                    allids.push($(this).val());
                })

                $.ajax({
                    type: "GET",
                    url: "{{ route('sendmailall') }}",
                    data: {
                        options: allids,
                    },
                    success: function(response) {
                        $('#success').html(response);
                    }
                }).done(function(data) {
                    var html_option = '';
                    if (data) {
                        $('#success').html(data);
                    }
                })

                // console.log($('input[name="options[]"]:checked').length);
                console.log(allids);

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
                        salary_id : salary_id,
                    },
                    success: function(response) {
                        $('#btn-reset').submit();
                        $('#success').html(response);
                    }
                })
                console.log(status);
            });

            console.log();
        });
    </script>
@endsection

@section('content')
    <!-- Hero -->
    <?php
    use Carbon\Carbon;
    ?>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Danh sách lương tháng
                </h1>
            </div>
            <h3 style="color: blue; font-size: 15px !important; text-align: center" id="success"></h3>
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
            <form action="">
                <div class="block-header">
                    <div class="">
                        <form action="{{ route('salary.index') }}" class="tree-most" method="get">
                            @csrf
                            <div class="orderby-wrapper">
                                <input type="text" class="orderby" id="name" value="{{ request()->name }}"
                                    name="name" placeholder="Nhập tên">
                                <label for="">Tháng:</label>
                                <select name="month" id="month" style="height: 30px">
                                    @if (request()->month)
                                        <option value="{{ request()->month }}">{{ request()->month }}</option>
                                    @endif
                                    <option value=""></option>
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" @if (Carbon::now()->month == $i)  @endif>
                                            {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                                <label for="">Năm:</label>
                                <select name="year" id="year" style="height: 30px">
                                    @if (request()->year)
                                        <option value="{{ request()->year }}">{{ request()->year }}</option>
                                    @endif
                                    <option value=""></option>
                                    @for ($i = -2; $i <= 2; $i++)
                                        <option value="{{ Carbon::now()->year + $i }}"
                                            @if (Carbon::now()->year + $i == Carbon::now()->year)  @endif>
                                            {{ Carbon::now()->year + $i }}
                                        </option>
                                    @endfor
                                </select>
                                <button class="btn-primary ml-2" id="submit"><i class="fas fa-search"></i> Tìm
                                    kiếm</button>
                                <a class="btn-secondary ml-2" id="btn-reset" href="{{ route('salary.index') }}"
                                    style="display: inline-block; padding: 3px 8px" id="reset"><i
                                        class="fas fa-sync-alt"></i>
                                    Reset</a>
                            </div>
                        </form>
                    </div>
                    <div>
                        <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary disabled btn-check-submit"
                            title="Duyệt">
                            <i class="fas fa-check"></i>
                        </a>
                        <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary disabled btn-check-submit"
                            id="checkboxAllEmail" title="Gửi mail">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                    <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                        href="{{ route('salary.create') }}">
                        Thêm
                    </a>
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
                                <th class="text-center">#</th>
                                <th class="d-none d-sm-table-cell">Nhân viên</th>
                                <th>Tháng</th>
                                <th>Năm</th>
                                <th>Tổng lương</th>
                                <th>Tên chủ tài khoản</th>
                                <th>Số tài khoản</th>
                                <th>Chi nhánh</th>
                                <th style="text-align: center">Trạng thái</th>
                                <th style="text-align: center">Lựa chọn</th>
                                <th style="text-align: center">Export PDF</th>
                                <th style="text-align: center"></th>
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
                                    <td class="text-center">{{ $sal->id }}</td>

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
                                        <em
                                            class="badge @if ($sal->status) badge-info @else badge-danger @endif">
                                            {{ $sal->status_name }}
                                        </em>
                                    </td>
                                    <td style="text-align: center">
                                        <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                                            href="{{ route('salary.edit', $sal->id) }}">
                                            Sửa
                                        </a>
                                        <form action="{{ route('salary.destroy', $sal->id) }}" method="post">
                                            @csrf
                                            @method("DELETE")
                                            <button style="margin-top: 5px" type="submit"
                                                class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary">
                                                Xóa
                                            </button>
                                        </form>
                                    </td>
                                    <td style="text-align: center">
                                        <a style="margin-top: 5px" href="{{ URL::to('admin/create/export', $sal->id) }}"
                                            class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary">
                                            PDF
                                        </a>
                                    </td>
                                    <td style="text-align: center;">
                                        <div style="display: flex; justify-content: center">
                                            <a style="text-align: center;padding: 2px; margin-right: 8px" href="{{route('sendmail', $sal->id)}}" title="Gủi mail"
                                                class="dt-button btn-link-mail buttons-copy btn btn-html5 btn-sm btn-primary">
                                                <i class="fas fa-envelope" style="font-size: 22px !important; margin-top: 5px;"></i>
                                            </a>
                                            <input type="checkbox" {{$sal->status ? 'checked' : '' }} class="toggle-class" data-id="{{$sal->id}}" data-toggle="toggle" title="Trạng thái">
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
