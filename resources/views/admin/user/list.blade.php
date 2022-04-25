@extends('layouts.backend')

@section('css_before')
@endsection
@section('js_after')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            var checkboxAll = $('#selectAll');
            var checkboxItem = $('input[name="options[]"]')
            var checkboxSubmit = $('.btn-check-submit');


            // checkbox all checked
            checkboxAll.change(function() {
                var isCheckedAll = $(this).prop('checked');
                checkboxItem.prop('checked', isCheckedAll);
                renderCheckAllSubmitBtn();
            });

            // checkbox item checked
            checkboxItem.change(function() {
                var isCheckedAll = checkboxItem.length === $('input[name="options[]"]:checked').length
                checkboxAll.prop('checked', isCheckedAll);
                renderCheckAllSubmitBtn();
            })

            // render check all submit changed
            function renderCheckAllSubmitBtn() {
                var checkedCount = $('input[name="options[]"]:checked').length;

                if (checkedCount > 0) {
                    checkboxSubmit.removeClass('disabled');
                } else {
                    checkboxSubmit.addClass('disabled');
                }
            }

            // checkbox all delete
            $('#checkboxDelete').click(function(event) {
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
                            var allids = [];
                            $('input[name="options[]"]:checked').each(function() {
                                allids.push($(this).val());
                            })

                            console.log(allids);
                            $.ajax({
                                type: "GET",
                                url: "{{ route('delete.user') }}",
                                data: {
                                    options: allids,
                                },
                                success: function(response) {
                                    location.reload(alert(response));
                                }
                            })
                        }
                    });

            })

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
        });
    </script>
@endsection

@section('content')
    @include('sweetalert::alert')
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
                <div class="row">
                    <div class="col-lg-6 col-md-6"></div>
                    <div class="col-lg-6 col-md-6 list-add">

                    </div>
                </div>
            </div>
            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">

            </div>
            <div class="block-content block-content-full">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table class="table table-bordered table-striped table-vcenter js-dataTable-full">
                    <thead>
                        <tr>
                            <th style="text-align: center">
                                <span class="custom-checkbox">
                                    <input type="checkbox" id="selectAll">
                                    <label for="selectAll"></label>
                                </span>
                            </th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th style="text-align:center">Nhóm</th>
                            <th style="text-align:center">Trạng thái</th>
                            <th style="text-align: center" width="10%">
                                <div class="display-center">
                                    <a class="dt-button buttons-copy btn-options btn list-add-btn btn-html5 btn-sm btn-primary"
                                        href="{{ route('user.create') }}" title="Thêm mới">
                                        <i class="fas fa-plus"></i>
                                    </a>
                                    <a class="dt-button-left btn-options buttons-copy btn btn-html5 btn-sm btn-primary disabled btn-check-submit"
                                        id="checkboxDelete" title="Xóa bản ghi được chọn ">
                                        <i class="fas fa-trash-alt text-danger"></i>
                                    </a>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td style="text-align: center">
                                    <span class="custom-checkbox">
                                        <input type="checkbox" name="options[]" value="{{ $user->id }}">
                                        <label for="checkbox1"></label>
                                    </span>
                                </td>
                                <td class="font-w600">
                                    <em class="text-muted">{{ $user->name }}</em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $user->email }} </em>
                                </td>
                                <td>
                                    <em class="text-muted">{{ $user->phone }} </em>
                                </td>

                                <td style="text-align:center">
                                    <em class="text-muted">{{ $user->group_name }} </em>
                                </td>
                                <td style="text-align:center">
                                    <em
                                        class="badge @if ($user->status) badge-info @else badge-danger @endif">{{ $user->status_name }}
                                    </em>
                                </td>


                                <td style="text-align: center">
                                    <div class="display-center">
                                        <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-options btn-primary"
                                            title="Sửa" href="{{ route('user.edit', $user->id) }}">
                                            <i class="fas fa-edit " style="font-size: 14px"></i>
                                        </a>
                                        <form action="{{ route('user.destroy', $user->id) }}" method="post">
                                            @csrf
                                            @method("DELETE")
                                            <button
                                                class="dt-button buttons-copy btn btn-html5 btn-sm btn-options btn-primary submit_delete"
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
            </div>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
