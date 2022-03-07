@extends('layouts.backend')

@section('css_before')
    <!-- Page JS Plugins CSS -->
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables/buttons-bs4/buttons.bootstrap4.min.css') }}">
@endsection

@section('js_after')
    <!-- Page JS Plugins -->
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.print.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.flash.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.colVis.min.js') }}"></script>

    <!-- Page JS Code -->
    <script src="{{ asset('js/pages/tables_datatables.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#reset').click(function() {
                $('#name').val("");
                $('#thang').val("");
                $('#nam').val("");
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
                    Danh sách lương tháng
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
                    <form action="{{ route('luongthang.index') }}" class="tree-most" method="get">
                        @csrf
                        <div class="orderby-wrapper">
                            <input type="text" class="orderby" id="name" value="{{ request()->name }}" name="name"
                                placeholder="Nhập tên">
                            <label for="">Tháng:</label>
                            <select name="thang" id="thang" style="height: 30px">
                                @if (request()->thang)
                                    <option value="{{ request()->thang }}">{{ request()->thang }}</option>
                                @endif
                                <option value=""></option>
                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" @if (Carbon::now()->month == $i)  @endif>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                            <label for="">Năm:</label>
                            <select name="nam" id="nam" style="height: 30px">
                                @if (request()->nam)
                                    <option value="{{ request()->nam }}">{{ request()->nam }}</option>
                                @endif
                                <option value=""></option>
                                @for ($i = -2; $i <= 2; $i++)
                                    <option value="{{ Carbon::now()->year + $i }}"
                                        @if (Carbon::now()->year + $i == Carbon::now()->year)  @endif>
                                        {{ Carbon::now()->year + $i }}
                                    </option>
                                @endfor
                            </select>
                            <button class="btn-primary ml-2" id="submit"><i class="fas fa-search"></i> Tìm kiếm</button>
                            <a class="btn-secondary ml-2" style="display: inline-block; padding: 3px 8px" id="reset"><i
                                    class="fas fa-sync-alt"></i> Reset</a>
                        </div>
                    </form>
                </div>
                <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                    href="{{ route('luongthang.create') }}">
                    Thêm lương tháng
                </a>
            </div>
            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" style="padding: 0px 20px">
                @if (Session::has('thanhcong'))
                    <h3 style="color: blue; font-size: 15px !important;">{{ Session::get('thanhcong') }}</h3>
                @endif
                @if (Session::has('thatbai'))
                    <h3 style="color: red; font-size: 15px !important;">{{ Session::get('thatbai') }}</h3>
                @endif
            </div>
            <div class="block-content block-content-full">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table class="table table-bordered table-striped table-vcenter ">
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th class="d-none d-sm-table-cell">Nhân viên</th>
                            <th>Tháng</th>
                            <th>Năm</th>
                            <th>Tổng lương</th>
                            <th>Tên chủ tài khoản</th>
                            <th>Số tài khoản</th>
                            <th>Chi nhánh</th>
                            <th style="text-align: center">Lựa chọn</th>
                            <th style="text-align: center">Export PDF</th>
                            <th style="text-align: center">Send mail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($luongthangs as $lt)
                            <tr>
                                <td class="text-center">{{ $lt->id }}</td>

                                <td class="">
                                    <em class="text-muted">{{ $lt->nhanvien->ho_ten }}</em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $lt->thang }} </em>
                                </td>

                                <td>
                                    <em class="text-muted">{{ $lt->nam }} </em>
                                </td>
                                <?php
                                $data = json_decode($lt->data_luong);
                                ?>
                                <td>
                                    <em class="text-muted">
                                        {{ $data->luong_duoc_nhan }}
                                    </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $lt->nhanvien->tenchu_taikhoan }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $lt->nhanvien->so_tai_khoan }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $lt->nhanvien->chi_nhanh }} </em>
                                </td>
                                <td style="text-align: center">
                                    <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                                        href="{{ route('luongthang.edit', $lt->id) }}">
                                        Sửa
                                    </a>
                                    <form action="{{ route('luongthang.destroy', $lt->id) }}" method="post">
                                        @csrf
                                        @method("DELETE")
                                        <button style="margin-top: 5px" type="submit"
                                            class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary">
                                            Xóa
                                        </button>
                                    </form>
                                </td>
                                <td style="text-align: center">
                                    <a style="margin-top: 5px" href="{{ route('luongthang.show', $lt->id) }}"
                                        class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary">
                                        PDF
                                    </a>
                                </td>
                                <td style="text-align: center">
                                    <a style="text-align: center" href="{{ route('sendmail', $lt->id) }}"
                                        class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary">
                                        Send Mail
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
