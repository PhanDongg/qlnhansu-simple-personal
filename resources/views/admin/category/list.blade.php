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

            $('.submit-form-category').click(function(e) {
                e.preventDefault();
                var url = $('#form-update').attr('action');
                $.ajax({
                    type: "PATCH",
                    url: url,
                    data: $('#form-update').serialize(),
                    success: function(response) {
                        if ($.isEmptyObject(response.error)) {
                            location.reload(alert(response.success));
                        }
                    },
                    error: function(reject) {
                        var response = $.parseJSON(reject.responseText);
                        console.log("hello");
                        $(".print-error-msg").find("ul").html('');
                        $(".print-error-msg").css('display', 'block');
                        $.each(response.errors, function(key, value) {
                            $(".print-error-msg").find("ul").append('<li>' + value +
                                '</li>');
                        });
                    }
                })
            })

            // edit category
            $('.edit-category').click(function(event) {

                var url = $(this).attr('data-url');
                $('#edit-category').modal('show');
                event.preventDefault();
                $.ajax({
                    //phương thức get
                    type: 'get',
                    url: url,
                    success: function(response) {
                        var status = response.data.status;
                        //đưa dữ liệu controller gửi về điền vào input trong form edit.
                        $('#edit-name').val(response.data.name);
                        $('#form-update').attr('action', '{{ asset('admin/category') }}/' +
                            response.data.id);
                    },
                    error: function(error) {

                    }
                })
            })

             // btn close reload
             $('#btn-close-add').click(function() {
                location.reload();
            })
            $('#btn-close-edit').click(function() {
                location.reload();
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
                    Danh sách danh mục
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

            </div>
            <div class="block-content block-content-full">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table class="table table-bordered table-striped table-vcenter ">
                    <thead>
                        <tr>
                            {{-- <th class="text-center" width="100px">Id</th> --}}
                            <th class="d-none d-sm-table-cell" style="text-align: center">Tên danh mục</th>
                            <th style="text-align: center" width="100px">Lựa chọn</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($category as $cate)
                            <tr>
                                {{-- <td style="text-align: center">{{ $cate->id }}</td> --}}
                                <td class="" style="text-align: center">
                                    <em class="text-muted">{{ $cate->name }}</em>
                                </td>

                                <td style="text-align: center">
                                    <div class="display-center">
                                        <button type="button"
                                            class="dt-button edit-category buttons-copy btn-options btn btn-html5 btn-sm btn-primary btn-edit"
                                            data-bs-toggle="modal" data-bs-target="#edit-category" title="Sửa"
                                            data-url="{{ route('category.show', $cate->id) }}">
                                            <i class="fas fa-edit " style="font-size: 14px"></i>
                                        </button>

                                        <form action="{{ route('category.destroy', $cate->id) }}" method="post">
                                            @csrf
                                            @method("DELETE")
                                            <button
                                                class="dt-button buttons-copy btn-options btn btn-html5 btn-sm btn-primary submit_delete btn-delete"
                                                title="Xóa" type="submit">
                                                <i class="fas fa-trash-alt text-danger"></i>
                                            </button>
                                        </form>
                                    </div>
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

        {{-- edit category --}}
        @include('admin.category.edit')
    </div>
    <!-- END Page Content -->
@endsection
