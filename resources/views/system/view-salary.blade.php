@extends('system.backend')

@section('css_before')
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">;
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">;
@endsection
@section('js_after')
    <script type="text/javascript">
        $(document).ready(function() {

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
                        <div class="">
                            <form action="{{ route('view.salary') }}" class="tree-most" method="get">
                                @csrf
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
                                        <a class="btn-secondary btn-reset ml-2" href="{{ route('view.salary') }}">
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
            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" style="padding: 0px 20px">
                @if (Session::has('success'))
                    <h3 style="color: blue; font-size: 15px !important;">{{ Session::get('success') }}</h3>
                @endif
                @if (Session::has('error'))
                    <h3 style="color: red; font-size: 15px !important;">{{ Session::get('error') }}</h3>
                @endif
            </div>
            <div class="block-content block-content-full">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table class="table table-bordered table-striped table-vcenter ">
                    <thead>
                        <tr>
                            <th class="text-center">Id</th>
                            <th>Nhân viên</th>
                            <th>Tháng</th>
                            <th>Năm</th>
                            <th>Tổng lương</th>
                            <th style="text-align: center">Xem chi tiết </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($list as $lt)
                            <tr>
                                <td class="text-center">{{ $lt->id }}</td>

                                <td class="">
                                    <em class="text-muted">{{ $lt->employee->name }}</em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $lt->month }} </em>
                                </td>

                                <td>
                                    <em class="text-muted">{{ $lt->year }} </em>
                                </td>
                                <?php
                                $data = json_decode($lt->data_salary);
                                ?>
                                <td>
                                    <em class="text-muted">
                                        {{ $data->received_salary }}
                                    </em>
                                </td>
                                <td style="text-align: center">
                                    <a style="margin-top: 5px" href="{{ URL::to('view-salary-pdf', $lt->id) }}"
                                        class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary">
                                        Chi tiết
                                    </a>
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
