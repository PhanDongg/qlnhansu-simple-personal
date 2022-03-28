@extends('system.backend')

@section('css_before')
@endsection
@section('js_after')
    <!-- Page JS Code -->
    <script src="{{ asset('js/pages/tables_datatables.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#reset').click(function() {
                console.log('hello');
                $('#name').val("");
                $('#thang').val("");
                $('#nam').val("");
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
                <div class="">
                    <form action="{{ route('view.diary') }}" class="tree-most" method="get">
                        @csrf
                        <div class="orderby-wrapper">
                            <select name="month" class="" style="height: 30px"  value="{{ request()->month }}" id="month">
                                @if (request()->month)
                                <option value="{{ request()->month }}">{{ request()->month }}</option>
                            @endif
                            <option value="">--Chọn tháng--</option>
                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}"
                                        @if (Carbon::now()->month == $i)  @endif>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                            <select name="year" class="" style="height: 30px"  value="{{ request()->year }}" id="year">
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
                            <button class="btn-primary ml-2" id="submit"><i class="fas fa-search"></i>Tính</button>
                            <a class="btn-secondary ml-2" href="{{route('view.diary')}}" style="display: inline-block; padding: 3px 8px" id="reset"><i
                                    class="fas fa-sync-alt"></i> Reset</a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="row" style="padding: 10px 20px" >
                <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3" style="padding: 0px 20px">
                    @if (request()->input())
                        <h3 style="color: blue; font-size: 15px !important;"> Tổng số ngày phép: ({{$offDay}})</h3>
                    @endif
                </div>
                <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3" style="padding: 0px 20px">
                    @if (request()->input())
                        <h3 style="color: blue; font-size: 15px !important;"> Tổng số ngày nghỉ: ({{$countDay}})</h3>
                    @endif
                </div>
                <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3" style="padding: 0px 20px">
                    @if (request()->input())
                        <h3 style="color: blue; font-size: 15px !important;"> Ngày phép còn lại: ({{$restDay}})</h3>
                    @endif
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
                                    {{ date('d/m/Y', strtotime($list->break_time )) }}

                                </td>
                                <td>
                                    {{ $list->number_days_off  }}
                                </td>
                                <td>
                                    {{ $list->maternity  }}
                                </td>
                                <td>
                                    {{ $list->reason_for_leave  }}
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
