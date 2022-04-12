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

            $('#btn-submit-category').click(function() {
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

            // add holiday
            $('#btn-submit-holiday').click(function() {
                var category_id = $('.category_id').val();
                var applicable_date = $('.applicable_date').val();
                var end_date = $('.end_date').val();
                var note = $('.note').val();
                var status = $('.status').is(":checked");
                var url = $(this).attr('data-url');

                console.log('url',url);
                $.ajax({
                    type: "post",
                    url: url,
                    data: {
                        category_id: category_id,
                        applicable_date: applicable_date,
                        end_date: end_date,
                        note: note,
                        status: status,
                    },
                    success: function(response) {
                        location.reload(alert(response));
                    },
                    error: function(reject) {
                        var response = $.parseJSON(reject.responseText);
                        $.each(response.errors, function(key, val) {
                            $("#enddate_error").text(val[0]);
                        })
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
                        var applicable = new Date(response.data.applicable_date).toLocaleDateString();
                        var end = new Date(response.data.end_date).toLocaleDateString();

                        $('.detail-applicable-date').text(applicable);
                        $('.detail-end-date').text(end);
                        $('.detail-note').text(response.data.note);
                        $('.detail-category').text(response.data.category_id);
                        $('.detail-number-day').text(response.data.number_day);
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
                        $('.edit_applicable_date').val(response.data.applicable_date);
                        $('.edit_end_date').val(response.data.end_date);
                        $('.edit_note').val(response.data.note);
                        $('.edit_status').prop('checked', status);
                        $('#form-update').attr('data-url', '{{ asset('/admin/holiday') }}/'+response.data.id)
                        console.log(status);

                    },
                    error: function(error) {

                    }
                })
            })

            // submit update holiday
            $('#form-update').submit(function() {
                var url = $(this).attr('data-url');
                console.log('hello');
                $.ajax({
                    type: "put",
                    url: url,

                    data: {
                        category_id: $('#update-category').val(),
                        applicable_date: $('#update-applicable-date').val(),
                        end_date: $('#update-end-date').val(),
                        note: $('#update-note').val(),
                        status: $('#update-status').is(":checked"),
                    },
                    success: function(response) {
                        location.reload(alert(response));
                    },
                    error: function(reject) {
                        var response = $.parseJSON(reject.responseText);
                        $.each(response.errors, function(key, val) {
                            $("#update-enddate-error").text(val[0]);
                        })
                    }
                })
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
                    <div class="col-lg-6 col-md-6">
                        <div class="form-search">
                            <form action="{{ route('holiday.index') }}" class="tree-most" method="get">
                                <div class="orderby-wrapper row">
                                    <div class="col-lg-6">
                                        <select name="year" id="year" class="form-search-select">
                                            <option value="">--Chọn năm-- </option>
                                            @for ($i = -2; $i <= 2; $i++)
                                                <option value="{{ Carbon::now()->year + $i }}"
                                                    @if (Carbon::now()->year + $i == app('request')->year) selected="selected" @endif>
                                                    {{ Carbon::now()->year + $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-lg-6 form-search-btn">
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
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 list-add ">
                        <button type="button" class="dt-button list-add-btn buttons-copy btn btn-html5 btn-sm btn-primary"
                            data-bs-toggle="modal" data-bs-target="#modal-category">
                            <i class="fas fa-plus"></i>
                            Danh mục
                        </button>
                        <button type="button" class="dt-button buttons-copy list-add-btn btn btn-html5 btn-sm btn-primary"
                            data-bs-toggle="modal" data-bs-target="#add-holiday">
                            <i class="fas fa-plus"></i>
                            Thêm mới
                        </button>
                    </div>
                </div>
            </div>
            <div class="block-content block-content-full">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table class="table table-bordered table-striped table-vcenter ">
                    <thead>
                        <tr>
                            <th class="text-center">Id</th>
                            <th class="d-none d-sm-table-cell" style="text-align: center">Tên danh mục</th>
                            <th style="text-align: center">Số ngày</th>
                            <th style="text-align: center">Ngày áp dụng</th>
                            <th style="text-align: center">Ngày kết thúc</th>
                            <th style="text-align: center">Thứ</th>
                            <th style="text-align: center">Trạng thái</th>
                            <th style="text-align: center">Lựa chọn</th>
                            <th style="text-align: center">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($holidays as $hol)
                            <tr key="{{$hol->id}}">
                                <td class="text-center">{{ $hol->id }}</td>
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
                                    {{ $hol->note }}
                                </td>
                                <td style="text-align: center">
                                    <em class="badge @if($hol->status == 'true' ) badge-info @else badge-danger @endif">
                                        <?php
                                        if ($hol->status == 'true') {
                                            echo 'Hiện';
                                        } elseif ($hol->status = 'false') {
                                            echo 'Ẩn';
                                        }
                                        ?>
                                        {{-- {{$hol->status}} --}}
                                    </em>
                                </td>

                                <td style="text-align: center">
                                    <button class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary edit-holiday btn-edit" data-url="{{route('holiday.show', $hol->id)}}"
                                        title="Sửa" data-bs-toggle="modal" data-bs-target="#edit-holiday">
                                        <i class="fas fa-edit " style="font-size: 14px"></i>
                                    </button>
                                    <form action="{{ route('holiday.destroy', $hol->id) }}" method="post">
                                        @csrf
                                        @method("DELETE")
                                        <button
                                            class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary submit_delete btn-delete"
                                            title="Xóa"type="submit">
                                            <i class="fas fa-trash-alt text-danger"></i>
                                        </button>
                                    </form>
                                </td>
                                <td style="text-align: center">
                                    <button class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary bg-secondary show-holiday btn-show" id="show-holiday"
                                        data-url="{{ route('holiday.show', $hol->id) }}"  data-bs-toggle="modal" data-bs-target="#detail-holiday" title="Chi tiết">
                                        <i class="fas fa-eye"></i>
                                    </button>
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
