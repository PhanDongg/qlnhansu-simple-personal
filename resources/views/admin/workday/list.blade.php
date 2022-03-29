@extends('layouts.backend')

@section('css_before')
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">;
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">;
@endsection
@section('js_after')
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
    <?php
    use Carbon\Carbon;
    ?>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Danh sách ngày công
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
                    <div class="form-search">
                        <form action="{{ route('workday.index') }}" class="tree-most" method="get">
                            @csrf
                            <div class="orderby-wrapper row">
                                <div class="col-lg-6">
                                    <select name="week" id="week" class="form-search-select">
                                        @if (request()->week)
                                            <option value="{{ request()->week }}">{{ request()->week }}</option>
                                        @endif
                                        <option value="">--Chọn tuần--</option>
                                        @for ($i = 1; $i <= 5; $i++)
                                            <option value="{{ $i }}" @if (Carbon::now()->week == $i)  @endif>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <div class="col-lg-6">
                                    <select name="month" id="month" class="form-search-select">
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
                                    <select name="year" id="year" class="form-search-select">
                                        @if (request()->year)
                                            <option value="{{ request()->year }}">{{ request()->year }}</option>
                                        @endif
                                        <option value="">--Chọn năm-- </option>
                                        @for ($i = -2; $i <= 2; $i++)
                                            <option value="{{ Carbon::now()->year + $i }}"
                                                @if (Carbon::now()->year + $i == Carbon::now()->year)  @endif>
                                                {{ Carbon::now()->year + $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="col-lg-6 form-search-btn">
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
                            </div>
                        </form>
                    </div>
                    <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                        href="{{ route('workday.create') }}">
                        Thêm
                    </a>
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
                                <th class="text-center">#</th>
                                <th>Tuần</th>
                                <th>Tháng</th>
                                <th>Năm</th>
                                <th>Ngày bắt đầu</th>
                                <th>Ngày kết thúc</th>
                                <th>Số ngày</th>
                                <th style="text-align: center">Lựa chọn</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($workday as $wk)
                                <tr id="sid{{ $wk->id }}">
                                    <td class="text-center">{{ $wk->id }}</td>
                                    <td>
                                        <em class="text-muted">{{ $wk->week }} </em>
                                    </td>

                                    <td>
                                        <em class="text-muted">{{ $wk->month }} </em>
                                    </td>
                                    <td>
                                        <em class="text-muted">{{ $wk->year }} </em>
                                    </td>
                                    <td>
                                        <em class="text-muted">{{ $wk->applicable_date }} </em>
                                    </td>
                                    <td>
                                        <em class="text-muted">{{ $wk->end_date }} </em>
                                    </td>

                                    <td>
                                        <em class="text-muted">{{ $wk->number_day }} </em>
                                    </td>

                                    <td style="text-align: center">
                                        <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                                            href="{{ route('workday.edit', $wk->id) }}">
                                            Sửa
                                        </a>
                                        <form action="{{ route('workday.destroy', $wk->id) }}" method="post">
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
            </form>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
