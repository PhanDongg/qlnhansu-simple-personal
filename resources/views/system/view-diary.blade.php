@extends('system.backend')

@section('css_before')
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">;
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">;
@endsection
@section('js_after')
    <!-- Page JS Code -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
@endsection

@section('content')
    <?php
    use Carbon\Carbon;
    ?>
    @include('sweetalert::alert')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Nhật ký ngày nghỉ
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
                        <div class="">
                            <form action="{{ route('view.diary') }}" class="tree-most" method="get">
                                <div class="orderby-wrapper row">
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
                                    <div class="col-lg-4 form-search-btn">
                                        <button class="btn-primary btn-search " id="submit">
                                            <i class="fas fa-search"></i> Tìm kiếm
                                        </button>
                                        <a class="btn-secondary btn-reset ml-2" href="{{ route('view.diary') }}">
                                            <i class="fas fa-sync-alt"></i>
                                            Đặt lại
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row system-diary-list" style="padding: 10px 0px">
                <div class="text-warning system-header-title">Tổng hợp nghỉ năm
                    [{{ $break_year }}]</div>
                <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3 system-diary-item">
                    <h3 style="color: blue; font-size: 15px !important;"> Tổng số ngày được nghỉ phép: ({{ $offDay }})
                    </h3>
                </div>
                <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3 system-diary-item ">
                    <h3 style="color: blue; font-size: 15px !important;"> Tổng số ngày nghỉ thường:
                        ({{ $countDay }})</h3>
                </div>
                <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3 system-diary-item">
                    <h3 style="color: blue; font-size: 15px !important;"> Tổng số ngày nghỉ thai sản:
                        ({{ $countMaternity }})</h3>

                </div>
                <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3 system-diary-item">
                    <h3 style="color: blue; font-size: 15px !important;"> Nghỉ vượt phép: ({{ $extraLeave }})</h3>
                </div>
            </div>
            <div class="block-content ">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table class="table table-bordered table-striped table-vcenter ">
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>Thời gian nghỉ</th>
                            <th>Số ngày nghỉ</th>
                            <th>Chế độ thai sản</th>
                            <th>Lí do nghỉ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lists as $list)
                            <tr>
                                <td class="text-center">{{ $list->id }}</td>
                                <td>
                                    {{ date('d/m/Y', strtotime($list->break_time)) }}

                                </td>
                                <td>
                                    {{ $list->number_days_off }}
                                </td>
                                <td>
                                    {{ $list->maternity }}
                                </td>
                                <td>
                                    {{ $list->reason_for_leave }}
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
