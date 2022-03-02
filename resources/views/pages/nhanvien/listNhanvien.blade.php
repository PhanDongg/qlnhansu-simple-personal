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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#reset').click(function() {
                console.log('hello');
                $('#name').val("");
                $('#trang-thai').val("");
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
                    Danh sách nhân viên <small
                        class="d-block d-sm-inline-block mt-2 mt-sm-0 font-size-base font-w400 text-muted">Plugin
                        Integration</small>
                </h1>
                <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-alt">
                        <li class="breadcrumb-item">Nhân viên</li>
                        <li class="breadcrumb-item" aria-current="page">
                            <a class="link-fx" href="">Plugin</a>
                        </li>
                    </ol>
                </nav>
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
                    <form action="{{ route('nhanvien.index') }}" class="tree-most" method="get">
                        @csrf
                        <div class="orderby-wrapper">
                            <label for="">Họ tên:</label>
                            <input type="text" class="orderby" id="name" value="{{ request()->name }}" name="name"
                                placeholder="Nhập tên">
                            <label for="">Trạng thái:</label>
                            <select name="trang_thai" id="trang-thai" value="{{ request()->trang_thai }} "
                                class="orderby" style="height: 30px">
                                @if (request()->trang_thai)
                                    <option value="{{ request()->trang_thai }}">{{ request()->trang_thai }}</option>
                                @endif
                                <option value="">Mặc định</option>
                                <option value="Đang làm việc">Đang làm việc</option>
                                <option value="Đã nghỉ việc">Đã nghỉ việc</option>
                            </select>
                            <button  class="btn-primary ml-2" id="submit" ><i class="fas fa-search"></i> Tìm kiếm</button>
                            <a class="btn-secondary ml-2" style="display: inline-block; padding: 3px 8px" id="reset"><i class="fas fa-sync-alt"></i> Reset</a>
                        </div>
                    </form>
                </div>
                <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary" href="{{ route('nhanvien.create') }}">
                    Thêm nhân viên
                </a>
            </div>
            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                @if (Session::has('thanhcong'))
                    <h3 style="color: blue">{{ Session::get('thanhcong') }}</h3>
                @endif
            </div>
            <div class="block-content block-content-full">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table class="table table-bordered table-striped table-vcenter js-dataTable-full">
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>Họ tên</th>
                            <th>Chức vụ</th>
                            <th>Số điện thoại</th>
                            <th>Ngày sinh</th>
                            <th>Email</th>
                            <th>Loại nhân viên</th>
                            <th>Ngày học việc</th>
                            <th>Ngày thử việc</th>
                            <th>Ngày làm chính thức</th>
                            <th>Trạng thái nhân viên</th>
                            <th>Ngày nghỉ việc</th>
                            <th>Lựa chọn</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($nhanvien as $nv)
                            <tr>
                                <td class="text-center">{{ $nv->id }}</td>
                                <td class="font-w600">
                                    <em class="text-muted">{{ $nv->ho_ten }}</em>
                                </td>
                                <td class="d-none d-sm-table-cell">
                                    <em class="text-muted">{{ $nv->chuc_vu }}</em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $nv->so_dien_thoai }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ date('d/m/Y', strtotime($nv->ngay_sinh)) }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $nv->email }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $nv->loai_nhan_vien }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ date('d/m/Y', strtotime($nv->ngay_hoc_viec)) }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ date('d/m/Y', strtotime($nv->ngay_thu_viec)) }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ date('d/m/Y', strtotime($nv->ngay_lam_chinh_thuc)) }}
                                    </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $nv->trang_thai_nhan_vien }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">
                                        <?php
                                        if ($nv->ngay_nghi_viec != null) {
                                            echo date('d/m/Y', strtotime($nv->ngay_nghi_viec));
                                        }
                                        ?>
                                    </em>
                                </td>
                                <td>
                                    <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                                        href="{{ route('nhanvien.edit', $nv->id) }}">
                                        Edit
                                    </a>
                                    <form action="{{ route('nhanvien.destroy', $nv->id) }}" method="post">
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
