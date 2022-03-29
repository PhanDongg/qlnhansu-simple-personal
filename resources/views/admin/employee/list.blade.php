@extends('layouts.backend')

@section('css_before')
@endsection

@section('js_after')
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
                    Danh sách nhân viên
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
        <!-- Dynamic Table Full -->
        <div class="block block-rounded" style="overflow-x: auto">
            <div class="block-header">
                <div class="">
                    <form action="{{ route('employee.index') }}" class="tree-most" method="get">
                        @csrf
                        <div class="orderby-wrapper">
                            <label for="">Họ tên:</label>
                            <input type="text" class="orderby" id="name" value="{{ request()->name }}" name="name"
                                placeholder="Nhập tên">
                            <label for="">Trạng thái:</label>
                            <select name="status" id="trang-thai" value="{{ request()->status }} " class="orderby"
                                style="height: 30px">
                                @if (request()->status)
                                    <option value="{{ request()->status }}">{{ request()->status }}</option>
                                @endif
                                <option value="">Mặc định</option>
                                <option value="Đang làm việc">Đang làm việc</option>
                                <option value="Đã nghỉ việc">Đã nghỉ việc</option>
                            </select>
                            <button class="btn-primary ml-2" id="submit"><i class="fas fa-search"></i> Tìm kiếm</button>
                            <a class="btn-secondary ml-2" style="display: inline-block; padding: 3px 8px" href="{{route('employee.index')}}" id="reset"><i
                                    class="fas fa-sync-alt"></i> Reset</a>
                        </div>
                    </form>
                </div>
                <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary" href="{{ route('employee.create') }}">
                    Thêm
                </a>
            </div>
            <div class="block-content ">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table class="table table-bordered table-striped table-vcenter ">
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>Họ tên</th>
                            <th style="width: 100px">Chức vụ</th>
                            <th>Số điện thoại</th>
                            <th>Ngày sinh</th>
                            <th>Email</th>
                            <th>Giới tính</th>
                            <th style="text-align: center" width="120px">Loại nhân viên</th>
                            <th style="text-align: center">Tài khoản đăng nhập</th>
                            <th style="text-align: center">Ngày học việc</th>
                            <th style="text-align: center">Ngày thử việc</th>
                            <th style="text-align: center">Ngày làm chính thức</th>
                            <th>Trạng thái </th>
                            <th style="text-align: center">Ngày nghỉ việc</th>
                            <th style="text-align: center" width="100px" >Lựa chọn</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($listsStaff as $ls)
                            <tr>
                                <td class="text-center">{{ $ls->id }}</td>
                                <td class="">
                                    {{ $ls->name }}
                                </td>
                                <td class="d-none d-sm-table-cell">
                                    {{ $ls->position }}
                                </td>
                                <td>
                                    {{ $ls->phone }}
                                </td>
                                <td>
                                    {{ date('d/m/Y', strtotime($ls->date_of_birth)) }}
                                </td>
                                <td>
                                    {{ $ls->email }}
                                </td>
                                <td>
                                    {{ $ls->sex }}
                                </td>
                                <td>
                                    {{ $ls->type_of_employee }}
                                </td>
                                <td>
                                    {{ $ls->username }}
                                </td>
                                {{-- <td>
                                    {{ $ls->password }}
                                </td> --}}

                                <td>
                                    @if ($ls->apprentice_day != null)
                                        {{ date('d/m/Y', strtotime($ls->apprentice_day)) }}
                                    @else
                                        {{ $ls->apprentice_day }}
                                    @endif
                                </td>
                                <td>
                                    @if ($ls->ngay_thu_viec != null)
                                        {{ date('d/m/Y', strtotime($ls->ngay_thu_viec)) }}
                                    @else
                                        {{ $ls->ngay_thu_viec }}
                                    @endif
                                </td>
                                <td>
                                    @if ($ls->official_day != null)
                                        {{ date('d/m/Y', strtotime($ls->official_day)) }}
                                    @else
                                        {{ $ls->official_day }}
                                    @endif
                                </td>
                                <td>
                                    {{ $ls->status }}
                                </td>
                                <td>
                                    @if ($ls->quit_job_day != null)
                                        {{ date('d/m/Y', strtotime($ls->quit_job_day)) }}
                                    @else
                                        {{ $ls->quit_job_day }}
                                    @endif
                                </td>
                                <td style="text-align: center">
                                    <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                                        href="{{ route('employee.edit', $ls->id) }}">
                                        Sửa
                                    </a>
                                    <form action="{{ route('employee.destroy', $ls->id) }}" method="post">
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
