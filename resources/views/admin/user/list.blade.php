@extends('layouts.backend')

@section('css_before')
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
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Danh sách người dùng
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
                    {{-- <form action="{{ route('user.index') }}" class="tree-most" method="get">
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
                    </form> --}}
                </div>
                <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary" href="{{ route('user.create') }}">
                    Thêm
                </a>
            </div>
            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                @if (Session::has('thanhcong'))
                    <h3 style="color: blue; font-size: 15px !important;">{{ Session::get('thanhcong') }}</h3>
                @endif
                @if (Session::has('thatbai'))
                    <h3 style="color: red; font-size: 15px !important;">{{ Session::get('thatbai') }}</h3>
                @endif
            </div>
            <div class="block-content block-content-full">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table class="table table-bordered table-striped table-vcenter js-dataTable-full">
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Nhóm</th>
                            <th>Trạng thái</th>
                            <th style="text-align: center" width="10%">Lựa chọn</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td class="text-center">{{ $user->id }}</td>
                                <td class="font-w600">
                                    <em class="text-muted">{{ $user->name }}</em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $user->email }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $user->phone }} </em>
                                </td>

                                <td>
                                    <em class="text-muted">{{ $user->group_name }} </em>
                                </td>
                                <td>
                                    <em
                                        class="badge @if ($user->status) badge-info @else badge-danger @endif">{{ $user->status_name }}
                                    </em>
                                </td>


                                <td style="text-align: center">
                                    <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                                        href="{{ route('user.edit', $user->id) }}">
                                        Sửa
                                    </a>
                                    <form action="{{ route('user.destroy', $user->id) }}" method="post">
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
