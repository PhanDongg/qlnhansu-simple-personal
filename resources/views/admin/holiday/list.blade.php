@extends('layouts.backend')
@section('css_before')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
@endsection
@section('js_after')
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>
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
            })

            $('#btn-submit').click(function() {
                var name = $('.name').val();

                $.ajax({
                    type: "GET",
                    url: "{{ route('category.store') }}",
                    data: {
                        name: name,
                    },
                    success: function(response) {
                        location.reload(alert(response));
                    }
                })
            })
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
                    Quản lý lịch nghỉ lễ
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
                <div class="form-search">
                    <form action="{{ route('diary.index') }}" class="tree-most" method="get">
                        <div class="orderby-wrapper row">
                            <div class="col-lg-6">
                                <input type="date" class="orderby form-search-input" id="name"
                                    value="{{ old('applicable_date', request()->applicable_date) }}"
                                    name="applicable_date" title="Ngày áp dụng">
                            </div>
                            <div class="col-lg-6">
                                <input type="date" class="orderby form-search-input" id="name"
                                    value="{{ old('end_date', request()->end_date) }}" name="end_date"
                                    title="Ngày kết thúc">
                            </div>
                            <div class="col-lg-6 form-search-btn">
                                <button class="btn-primary btn-search ml-2" id="submit"><i class="fas fa-search"></i>
                                    Tìm kiếm
                                </button>
                                <a class="btn-secondary btn-reset ml-2" href="{{ route('diary.index') }}" id="reset">
                                    <i class="fas fa-sync-alt"></i>
                                    Reset
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
                <div>
                    <button type="button" class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                        data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <i class="fas fa-plus"></i>
                        Danh mục
                    </button>
                    <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary" href="{{ route('diary.create') }}"
                        title="Thêm mới">
                        <i class="fas fa-plus"></i>
                        Thêm mới
                    </a>
                </div>
            </div>
            <div class="block-content block-content-full">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table class="table table-bordered table-striped table-vcenter ">
                    <thead>
                        <tr>
                            {{-- <th class="text-center">#</th> --}}
                            <th class="d-none d-sm-table-cell">Tên danh mục</th>
                            <th>Số ngày</th>
                            <th>Ngày áp dụng</th>
                            <th>Ngày kết thúc</th>
                            <th>Thứ</th>
                            <th>Trạng thái</th>
                            <th style="text-align: center">Lựa chọn</th>
                            <th style="text-align: center">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($holidays as $hol)
                            <tr>
                                {{-- <td class="text-center">{{ $hol->id }}</td> --}}
                                <td class="">
                                    <em class="text-muted">{{ $hol->holiday->name }}</em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $hol->number_day }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ date('d/m/Y', strtotime($hol->applicable_date)) }}
                                    </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ date('d/m/Y', strtotime($hol->end_date)) }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $hol->note }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $hol->status }} </em>
                                </td>

                                <td style="text-align: center">
                                    <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary" title="Sửa"
                                        style="width: 40px; height: 32px;" href="{{ route('diary.edit', $hol->id) }}">
                                        <i class="fas fa-edit " style="font-size: 14px"></i>
                                    </a>
                                    <form action="{{ route('diary.destroy', $hol->id) }}" method="post">
                                        @csrf
                                        @method("DELETE")
                                        <button
                                            class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary submit_delete"
                                            title="Xóa" style="margin-top: 5px;width: 40px; height: 32px;" type="submit">
                                            <i class="fas fa-trash-alt text-danger"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{-- {{ $diary->links() }} --}}
            </div>
        </div>
        <!-- END Dynamic Table Full -->
        <!-- Button trigger modal -->


        <!-- Modal create category -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Thêm danh mục nghỉ lễ</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="">Tên danh mục a</label>
                            <input type="text" id="name" class=" name form-control" name="name">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button type="button" class="btn btn-primary" id="btn-submit">Thêm mới</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END Page Content -->
@endsection
