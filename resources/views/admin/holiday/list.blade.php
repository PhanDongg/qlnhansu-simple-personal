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

            $('#applicable_date').datepicker({
                format: "dd/mm/yyyy",
                autoclose: true,
                keyboardNavigation: false,
            });
            $('#applicable_date').keydown(false);

            $('#end_date').datepicker({
                format: "dd/mm/yyyy",
                autoclose: true,
                keyboardNavigation: false,
            });
            $('#end_date').keydown(false);

            $('#update-applicable-date').datepicker({
                format: "dd/mm/yyyy",
                autoclose: true,
                keyboardNavigation: false,
            });
            $('#update-applicable-date').keydown(false);

            $('#update-end-date').datepicker({
                format: "dd/mm/yyyy",
                autoclose: true,
                keyboardNavigation: false,
            });
            $('#update-end-date').keydown(false);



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

                            $.ajax({
                                type: "GET",
                                url: "{{ route('delete.holiday') }}",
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

            // add category
            $('.btn-submit-category').click(function(e) {
                e.preventDefault();
                var url = $("#form-add-category").attr('data-url');
                $.ajax({
                    type: "post",
                    url: url,
                    data: $("#form-add-category").serialize(),
                    success: function(response) {
                        if ($.isEmptyObject(response.error)) {

                            location.reload(alert(response.success));
                        }
                    },
                    error: function(reject) {
                        var response = $.parseJSON(reject.responseText);
                        $(".print-error-msg").find("ul").html('');
                        $(".print-error-msg").css('display', 'block');
                        $.each(response.errors, function(key, value) {
                            $(".print-error-msg").find("ul").append('<li>' + value +
                                '</li>');
                        });
                    }
                })
            })

            // add holiday
            $('#btn-submit-holiday').click(function(e) {
                e.preventDefault();
                var url = $("#form-add").attr('data-url');

                let applicableDate =  $('#applicable_date').val();
                $('#applicable_date').val(applicableDate.split("/").reverse().join("-"));

                let endDate =  $('#end_date').val();
                $('#end_date').val(endDate.split("/").reverse().join("-"));

                $.ajax({
                    type: "post",
                    url: url,
                    data: $("#form-add").serialize(),
                    success: function(response) {
                        if ($.isEmptyObject(response.error)) {
                            location.reload(alert(response.success));
                        } else {
                            alert(response.error);
                        }
                    },
                    error: function(reject) {
                        var response = $.parseJSON(reject.responseText);
                        $(".print-error-msg").find("ul").html('');
                        $(".print-error-msg").css('display', 'block');
                        $.each(response.errors, function(key, value) {
                            $(".print-error-msg").find("ul").append('<li>' + value +
                                '</li>');
                        });
                    }
                })
            })

            // show holiday
            $('.show-holiday').click(function() {
                var url = $(this).attr('data-url');

                $.ajax({
                    type: 'get',
                    url: url,
                    success: function(response) {
                        var applicable = new Date(response.data.applicable_date)
                            .toLocaleDateString();
                        var end = new Date(response.data.end_date).toLocaleDateString();

                        $('.detail-applicable-date').text(applicable);
                        $('.detail-end-date').text(end);
                        $('.detail-note').text(response.data.note);
                        $('.detail-dayoff').text(response.data.day_of_week);
                        $('.detail-category').text(response.data.category_id);
                        $('.detail-number-day').text(response.data.number_day);
                        console.log($('.detail-note').text(response.data.note));
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        //xử lý lỗi tại đây
                    }
                })
            })

            //edit holiday
            $('.edit-holiday').click(function(event) {
                var url = $(this).attr('data-url');
                $('#edit-holiday').modal('show');
                event.preventDefault();
                $.ajax({
                    //phương thức get
                    type: 'get',
                    url: url,
                    success: function(response) {
                        var status = response.data.status;
                        //đưa dữ liệu controller gửi về điền vào input trong form edit.
                        $('#update-id').val(response.data.id)
                        $('.edit_category_id').val(response.data.category_id);
                        $('.edit_applicable_date').val(response.data.applicable_date.split("-").reverse().join("/"));
                        $('.edit_end_date').val(response.data.end_date.split("-").reverse().join("/"));
                        $('.edit_note').val(response.data.note);
                        if (status == 1) {
                            $('.edit_status').prop('checked', status);
                        }
                        $('#form-update').attr('action', '{{ asset('admin/holiday') }}/' +
                            response.data.id);

                    },
                    error: function(error) {

                    }
                })
            })

            // submit update holiday
            $('.update-form-holiday').click(function(e) {
                e.preventDefault();
                var url = $('#form-update').attr('action');

                let updateApplicableDate =  $('#update-applicable-date').val();
                $('#update-applicable-date').val(updateApplicableDate.split("/").reverse().join("-"));

                let updateEndDate =  $('#update-end-date').val();
                $('#update-end-date').val(updateEndDate.split("/").reverse().join("-"));

                $.ajax({
                    type: "put",
                    url: url,
                    data: $('#form-update').serialize(),
                    success: function(response) {
                        if ($.isEmptyObject(response.error)) {
                            location.reload(alert(response.success));
                        } else {
                            alert(response.error);
                        }
                    },
                    error: function(reject) {
                        var response = $.parseJSON(reject.responseText);
                        $(".print-error-msg").find("ul").html('');
                        $(".print-error-msg").css('display', 'block');
                        $.each(response.errors, function(key, value) {
                            $(".print-error-msg").find("ul").append('<li>' + value +
                                '</li>');
                        });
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

    use Carbon\Carbon;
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
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="form-search">
                            <form action="{{ route('holiday.index') }}" class="tree-most" method="get">
                                <div class="orderby-wrapper row">
                                    <div class="col-lg-4">
                                        <label for="">Năm</label>
                                        <select name="year" id="year" class="form-search-select">
                                            <option value="">--Chọn năm-- </option>
                                            @for ($i = -2; $i <= 2; $i++)
                                                @if (app('request')->year)
                                                    <option value="{{ Carbon::now()->year + $i }}"
                                                        @if (Carbon::now()->year + $i == app('request')->year) selected="selected" @endif>
                                                        {{ Carbon::now()->year + $i }}
                                                    </option>
                                                    @else
                                                    <option value="{{ Carbon::now()->year + $i }}"
                                                        @if (Carbon::now()->year + $i == Carbon::now()->year) selected="selected" @endif>
                                                        {{ Carbon::now()->year + $i }}
                                                    </option>
                                                @endif
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-lg-4 form-search-btn">
                                        <button class="btn-primary btn-search ml-2" id="submit"><i
                                                class="fas fa-search"></i>
                                            Tìm kiếm
                                        </button>
                                        <a class="btn-secondary btn-reset ml-2" href="{{ route('holiday.index') }}"
                                            id="reset">
                                            <i class="fas fa-sync-alt"></i>
                                            Reset
                                        </a>
                                    </div>
                                    <div class="col-lg-4 col-md-4 form-search-btn left">
                                        <button type="button"
                                            class="dt-button  buttons-copy btn-form-add btn btn-html5 btn-sm btn-primary"
                                            data-bs-toggle="modal" data-bs-target="#modal-category">
                                            <i class="fas fa-plus"></i>
                                            Danh mục
                                        </button>
                                        <button type="button"
                                            class="dt-button buttons-copy btn-form-add btn btn-html5 btn-sm btn-primary"
                                            data-bs-toggle="modal" data-bs-target="#add-holiday">
                                            <i class="fas fa-plus"></i>
                                            Thêm mới
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
            <div class="block-content block-content-full">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table class="table table-bordered table-striped table-vcenter ">
                    <thead>
                        <tr>
                            <th style="text-align: center">
                                <span class="custom-checkbox">
                                    <input type="checkbox" id="selectAll">
                                    <label for="selectAll"></label>
                                </span>
                            </th>
                            <th style="text-align: center">Tên danh mục</th>
                            <th style="text-align: center">Số ngày</th>
                            <th style="text-align: center">Ngày áp dụng</th>
                            <th style="text-align: center">Ngày kết thúc</th>
                            <th style="text-align: center">Thứ</th>
                            <th style="text-align: center">Trạng thái</th>
                            <th style="text-align: center; width: 150px">
                                <a class="dt-button-left btn-options buttons-copy btn btn-html5 btn-sm btn-primary disabled btn-check-submit"
                                    id="checkboxDelete" title="Xóa bản ghi được chọn ">
                                    <i class="fas fa-trash-alt text-danger"></i>
                                </a>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($holidays as $hol)
                            <tr key="{{ $hol->id }}">
                                <td style="text-align: center">
                                    <span class="custom-checkbox">
                                        <input type="checkbox" name="options[]" value="{{ $hol->id }}">
                                        <label for="checkbox1"></label>
                                    </span>
                                </td>
                                <td class="" style="text-align: center">
                                    {{ $hol->category->name }}
                                </td>
                                <td style="text-align: center">
                                    <em class="bg-success" style="padding: 2px 16px; border-radius: 4px">
                                        {{ $hol->number_day }}
                                    </em>
                                </td>
                                <td style="text-align: center">
                                    {{ date('d/m/Y', strtotime($hol->applicable_date)) }}

                                </td>
                                <td style="text-align: center">
                                    {{ date('d/m/Y', strtotime($hol->end_date)) }}
                                </td>
                                <td style="text-align: center">
                                    {{ $hol->day_of_week }}
                                </td>
                                <td style="text-align: center">
                                    <em
                                        class="badge @if ($hol->status == 1) badge-info @else badge-danger @endif">
                                        <?php
                                        if ($hol->status == 1) {
                                            echo 'Hiện';
                                        } elseif ($hol->status == 0) {
                                            echo 'Ẩn';
                                        }
                                        ?>
                                        {{-- {{$hol->status}} --}}
                                    </em>
                                </td>

                                <td style="text-align: center">
                                    <div class="display-center">
                                        <button
                                            class="dt-button buttons-copy btn btn-html5 btn-sm btn-options btn-primary edit-holiday btn-edit"
                                            data-url="{{ route('holiday.show', $hol->id) }}" title="Sửa"
                                            data-bs-toggle="modal" data-bs-target="#edit-holiday">
                                            <i class="fas fa-edit " style="font-size: 14px"></i>
                                        </button>
                                        <form action="{{ route('holiday.destroy', $hol->id) }}" method="post">
                                            @csrf
                                            @method("DELETE")
                                            <button
                                                class="dt-button buttons-copy btn btn-html5 btn-options btn-sm btn-primary submit_delete btn-delete"
                                                title="Xóa" type="submit">
                                                <i class="fas fa-trash-alt text-danger"></i>
                                            </button>
                                        </form>
                                        <button
                                            class="dt-button buttons-copy btn btn-html5 btn-sm btn-options btn-primary bg-secondary show-holiday btn-show"
                                            id="show-holiday" data-url="{{ route('holiday.show', $hol->id) }}"
                                            data-bs-toggle="modal" data-bs-target="#detail-holiday" title="Chi tiết">
                                            <i class="fas fa-eye"></i>
                                        </button>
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


        <!-- Modal create category -->
        @include('admin.category.add')

        <!-- Modal create holiday -->
        @include('admin.holiday.add')

        <!-- Modal detail holiday -->
        @include('admin.holiday.detail')

        <!-- Modal edit holiday -->
        @include('admin.holiday.edit')
    </div>
    <!-- END Page Content -->
@endsection
