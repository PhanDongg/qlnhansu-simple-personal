@extends('layouts.backend')

@section('css_before')
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">;
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">;
@endsection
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
    <?php
    use Carbon\Carbon;
    ?>
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Danh sách nghỉ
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
        <!-- Info -->

        <!-- END Info -->

        <!-- Dynamic Table Full -->
        <div class="block block-rounded" style="overflow-x: auto">
            <div class="block-header">
                <div class="form-search">
                    <form action="{{ route('timekeep.index') }}" class="tree-most" method="get">
                        @csrf
                        <div class="orderby-wrapper row">
                            <div class="col-lg-6">
                                <select name="name" id="name" value="{{ request()->name }} "
                                    class="orderby form-search-select">
                                    @if (request()->name)
                                        <option value="{{ request()->name }}">{{ request()->name }}</option>
                                    @endif
                                    <option value="">--Chọn nhân viên--</option>
                                    @foreach ($employee as $emp)
                                        <option value="{{ $emp->name }}">{{ $emp->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-6">
                                <select name="month" class="form-search-select" value="{{ request()->month }}"
                                    id="thang">
                                    @if (request()->month)
                                        <option value="{{ request()->month }}">{{ request()->month }}</option>
                                    @endif
                                    <option value="">--Chọn tháng--</option>
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" @if (Carbon::now()->month == $i)  @endif>
                                            {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-lg-6">
                                <select name="year" class="form-search-select" value="{{ request()->year }}" id="year">
                                    @if (request()->year)
                                        <option value="{{ request()->year }}">{{ request()->year }}</option>
                                    @endif
                                    <option value="">--Chọn năm--</option>
                                    @for ($i = -2; $i <= 2; $i++)
                                        <option value="{{ Carbon::now()->year + $i }}"
                                            @if (Carbon::now()->year + $i == Carbon::now()->year)  @endif>
                                            {{ Carbon::now()->year + $i }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-lg-6 form-search-btn">
                                <button class="btn-primary btn-search ml-2" id="submit"><i class="fas fa-search"></i>
                                    Tìm kiếm
                                </button>
                                <a class="btn-secondary btn-reset ml-2" href="{{ route('timekeep.index') }}" id="reset">
                                    <i class="fas fa-sync-alt"></i>
                                    Reset
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
                <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary" href="{{ route('timekeep.create') }}">
                    Thêm
                </a>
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
                            <th class="text-center">#</th>
                            <th>Họ tên</th>
                            <th>Thời gian nghỉ</th>
                            <th>Số ngày nghỉ</th>
                            <th>Chế độ thai sản</th>
                            <th>Lí do nghỉ</th>
                            <th style="width: 10%; text-align: center">Lựa chọn</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($timekeeps as $tk)
                            <tr>
                                <td class="text-center">{{ $tk->id }}</td>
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
                                    <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                                        href="{{ route('timekeep.edit', $tk->id) }}">
                                        Sửa
                                    </a>
                                    <form action="{{ route('timekeep.destroy', $tk->id) }}" method="post">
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
