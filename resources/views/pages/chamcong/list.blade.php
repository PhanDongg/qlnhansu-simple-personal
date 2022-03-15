@extends('layouts.backend')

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
                <div class="">
                    <form action="{{ route('chamcong.index') }}" class="tree-most" method="get">
                        @csrf
                        <div class="orderby-wrapper">
                            <select name="name" id="name" value="{{ request()->name }} " class="orderby"
                                style="height: 30px">
                                @if (request()->name)
                                <option value="{{ request()->name }}">{{ request()->name }}</option>
                            @endif
                                <option value="">--Chọn nhân viên--</option>
                                @foreach ($nhanviens as $nv)
                                    <option value="{{ $nv->ho_ten }}">{{ $nv->ho_ten }}</option>
                                @endforeach
                            </select>
                            <select name="thang" class="" style="height: 30px"  value="{{ request()->thang }}" id="thang">
                                @if (request()->thang)
                                <option value="{{ request()->thang }}">{{ request()->thang }}</option>
                            @endif
                            <option value="">--Chọn tháng--</option>
                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}"
                                        @if (Carbon::now()->month == $i)  @endif>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                            <select name="nam" class="" style="height: 30px"  value="{{ request()->nam }}" id="nam">
                                @if (request()->nam)
                                <option value="{{ request()->nam }}">{{ request()->nam }}</option>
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
                            <a class="btn-secondary ml-2" href="{{route('chamcong.index')}}" style="display: inline-block; padding: 3px 8px" id="reset"><i
                                    class="fas fa-sync-alt"></i> Reset</a>
                        </div>
                    </form>
                </div>
                <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary" href="{{ route('chamcong.create') }}">
                    Thêm
                </a>
            </div>
            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" style="padding: 0px 20px">
                @if (request()->input())
                    <h3 style="color: blue; font-size: 15px !important;"> Tổng số ngày nghỉ: ({{ $count }})</h3>
                @endif
                @if (Session::has('thanhcong'))
                    <h3 style="color: blue; font-size: 15px !important;">{{ Session::get('thanhcong') }}</h3>
                @endif
                @if (Session::has('thatbai'))
                    <h3 style="color: red; font-size: 15px !important;">{{ Session::get('thatbai') }}</h3>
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
                        @foreach ($lists as $list)
                            <tr>
                                <td class="text-center">{{ $list->id }}</td>
                                <td class="">
                                    {{ $list->nhanvien->ho_ten }}
                                </td>
                                <td>
                                    {{ date('d/m/Y', strtotime($list->thoi_gian_nghi)) }}

                                </td>
                                <td>
                                    {{ $list->so_ngay_nghi }}
                                </td>
                                <td>
                                    {{ $list->che_do_thai_san }}
                                </td>
                                <td>
                                    {{ $list->li_do_nghi }}
                                </td>

                                <td style="text-align: center">
                                    <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                                        href="{{ route('chamcong.edit', $list->id) }}">
                                        Sửa
                                    </a>
                                    <form action="{{ route('chamcong.destroy', $list->id) }}" method="post">
                                        @csrf
                                        @method("DELETE")
                                        <button style="margin-top: 5px" type="submit"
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
