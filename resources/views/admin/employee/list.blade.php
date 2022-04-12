@extends('layouts.backend')

@section('css_before')
@endsection

@section('js_after')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
    <script type="text/javascript">
        // confirm delete
        $('.submit_delete').click(function(event) {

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
        });
    </script>
@endsection

@section('content')
    <?php
    use App\Helpers\Helper;
    ?>
    @include('sweetalert::alert')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Danh sách nhân viên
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
                    <div class="col-lg-6 col-md-6">
                        <div class="form-search">
                            <form action="{{ route('employee.index') }}" class="tree-most" method="get">
                                <div class="orderby-wrapper row">
                                    <div class="col-lg-6">
                                        <input type="text" class="orderby form-search-input" id="name"
                                            value="{{ old('name', request()->name) }}" name="name" placeholder="Nhập tên">
                                    </div>
                                    <div class="col-lg-6">
                                        <?php echo Helper::renderStatusEmployee('status', app('request')->status, '', 'orderby form-search-select', 0); ?>
                                    </div>

                                    <div class="col-lg-6 form-search-btn">
                                        <button class="btn-primary btn-search ml-2" id="submit"><i
                                                class="fas fa-search"></i>
                                            Tìm kiếm
                                        </button>
                                        <a class="btn-secondary btn-reset ml-2" href="{{ route('employee.index') }}"
                                            id="reset">
                                            <i class="fas fa-sync-alt"></i>
                                            Đặt lại
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 list-add">
                        <a class="dt-button buttons-copy btn list-add-btn btn-html5 btn-sm btn-primary"
                            href="{{ route('employee.create') }}" title="Thêm mới">
                            <i class="fas fa-plus"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="block-content ">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table class="table table-bordered table-striped table-vcenter ">
                    <thead>
                        <tr>
                            {{-- <th class="text-center">#</th> --}}
                            <th width="200px">Họ tên</th>
                            <th style="width: 100px">Chức vụ</th>
                            <th>Số điện thoại</th>
                            <th>Ngày sinh</th>
                            <th>Email</th>
                            <th>Giới tính</th>
                            <th style="text-align: center" width="120px">Loại nhân viên</th>
                            <th style="text-align: center">Tài khoản đăng nhập</th>
                            <th style="text-align: center" width="100px">Hành động</th>
                            <th style="text-align: center">Ngày học việc</th>
                            <th style="text-align: center">Ngày thử việc</th>
                            <th style="text-align: center">Ngày làm chính thức</th>
                            <th>Trạng thái </th>
                            <th style="text-align: center">Ngày nghỉ việc</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($listsStaff as $ls)
                            <tr>
                                {{-- <td class="text-center">{{ $ls->id }}</td> --}}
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
                                <td style="text-align: center">
                                    <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary" title="Sửa"
                                        style="width: 40px; height: 32px;" href="{{ route('employee.edit', $ls->id) }}">
                                        <i class="fas fa-edit " style="font-size: 14px"></i>
                                    </a>
                                    <form action="{{ route('employee.destroy', $ls->id) }}" method="post">
                                        @csrf
                                        @method("DELETE")
                                        <button
                                            class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary submit_delete"
                                            title="Xóa" style="margin-top: 5px;width: 40px; height: 32px;" type="submit" >
                                            <i class="fas fa-trash-alt text-danger"></i>
                                        </button>
                                    </form>
                                </td>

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
<<<<<<< HEAD
                                <td style="text-align: center">
                                    <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary" title="Sửa"
                                        style="width: 40px; height: 32px;" href="{{ route('employee.edit', $ls->id) }}">
                                        <i class="fas fa-edit " style="font-size: 14px"></i>
                                    </a>
                                    <form action="{{ route('employee.destroy', $ls->id) }}" method="post">
                                        @csrf
                                        @method("DELETE")
                                        <button
                                            class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary submit_delete"
                                            title="Xóa" style="margin-top: 5px;width: 40px; height: 32px;" type="submit">
                                            <i class="fas fa-trash-alt text-danger"></i>
                                        </button>
                                    </form>
                                </td>
=======
                                
>>>>>>> c59d9952a717dd47c030fd7adcc9703d33d92a51

                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $listsStaff->links() }}
            </div>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
