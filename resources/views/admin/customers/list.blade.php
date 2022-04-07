@extends('layouts.backend')

@section('css_before')
@endsection

@section('js_after')
    @include('../../function/dropConfirm')
<script type="text/javascript">
    $(document).ready(function() {
    let timeout = null;
    $('#search_name').keyup(function (e) {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            let query = $(this).val();
            let _token = $('input[name="_token"]').val();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                type: 'POST',
                url: '{{ route('customerSearchAjax') }}',
                dataType: 'text',
                data: {
                    _token:_token,
                    query:query,
                },
                success: function (response) {
                    const result = JSON.parse(response)
                    // convert JSON to javascript object
                    // console.log(response)
                    let option_list = "";
                    result.map(element => {
                        option_list += '<option value="'+ element.name +'">'
                    });
                    // console.log(option_list)
                    $('#datalist-customer').html(option_list)
                }
            });
        }, 100);
    });
    });
</script>
@endsection

@section('content')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Danh sách khách hàng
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
                <div class="" style="width: 100%">
                    <form action="{{ route('customer.index') }}" class="tree-most" method="GET" ">
                        {{-- @csrf --}}
                        <div class="orderby-wrapper">
                            <div class="row">
                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                    <div class="form-group">
                                        @include('../../components/inputName')
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                    <div class="form-group">
                                        <label for="">Số điện thoại</label><br>
                                        <input type="text" class="orderby form-control" value="{{ old('search_phone',request()->search_phone) }}" name="search_phone"
                                            placeholder="Nhập số điện thoại">
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                    <div class="form-group">
                                        <label for="">Khách hàng tiềm năng:</label><br>
                                        <select name="search_potential" class="orderby form-control" ">
                                            <option @if( old('search_potential',request()->search_potential) == null) selected @endif value="">--- Khách hàng tiềm năng ---</option>
                                            <option @if( old('search_potential',request()->search_potential) != null && old('search_potential',request()->search_potential) == 0) selected @endif value="0">Không có tiềm năng</option>
                                            <option @if(old('search_potential',request()->search_potential) == 1) selected @endif value="1">Có tiềm năng</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                    <div class="form-group">
                                        <label for="">Tệp khách hàng:</label><br>
                                        {{-- <select name="search_file" id="file" class="orderby form-control" style="height: auto">
                                            <option value="0">Trong nước</option>
                                            <option value="1">Quốc tế</option>
                                        </select> --}}
                                        <select name="search_file" class="orderby form-control" ">
                                            <option @if( old('search_file',request()->search_file) == null) selected @endif value="">--- Lựa chọn tệp khách hàng ---</option>
                                            <option @if( old('search_file',request()->search_file) != null && old('search_file',request()->search_file) == 0) selected @endif value="0">Trong nước</option>
                                            <option @if(old('search_file',request()->search_file) == 1) selected @endif value="1">Quốc tê</option>
                                        </select>
                                        {{-- <?php echo \App\Helpers\Helper::renderSelectStatus('search_file',app('request')->search_file,'','orderby form-control',0);?> --}}
                                        {{-- tìm hiểu phương thức này --}}
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                    <div class="orderby-wrapper__item">

                                            <button class="btn-primary button mr-2" id="submit"><i class="fas fa-search"></i> <span>Tìm kiếm</span></button>
                                            <a href="{{route('customer.index')}}" class="button btn-secondary mr-2" style="display: inline-block; padding: 3px 8px" id="reset"><i
                                                    class="fas fa-sync-alt"></i> <span>Reset</span></a>
                                            <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary btn-add mr-2" href="{{ route('customer.create') }}">
                                                <i class="fas fa-plus"></i>
                                            </a>

                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4  orderby-wrapper__none">

                                    <div style="height: 100%; display: flex; align-items: center">
                                    <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary" href="{{ route('customer.create') }}">
                                        Thêm
                                    </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" style="padding: 0px 20px">
                    @if (Session::has('success'))
                    <script>
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: 'Xóa bản ghi thành công',
                            showConfirmButton: false,
                            timer: 1500
                            })
                    </script>
                @endif
                @if (Session::has('error'))
                    <script>
                        Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Xóa bản ghi thất bại!',
                        footer: '<a href="">Đi đến trang trợ giúp.</a>'
                        })
                    </script>

                @endif
                 @if (Session::has('exist'))
                    <script>
                        Swal.fire({
                        icon: 'warning',
                        title: 'Used!',
                        text: 'Bản ghi này đang được sử dụng.',
                        })
                    </script>
                @endif
            </div>

            <div class="block-content ">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter ">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Họ tên</th>
                                <th>Số điện thoại</th>
                                <th>Email</th>
                                <th>Skype</th>
                                <th>Địa chỉ</th>
                                <th>Khách hàng tiềm năng</th>
                                <th>Tệp khách hàng</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($customers as $index => $customer)
                                <tr>
                                    <td class="text-center">{{  number_format($index +1) }}</td>
                                    <td class="">
                                        {{ $customer->name }}
                                    </td>
                                    <td class="d-none d-sm-table-cell">
                                        {{ $customer->phone }}
                                    </td>
                                    <td>
                                        {{ $customer->email }}
                                    </td>
                                    <td>
                                        {{  $customer->skype}}
                                    </td>
                                    <td>
                                        {{ $customer->address }}
                                    </td>
                                    <td>
                                        {{ $customer->potential == 0 ? "Không" : "Có" }}
                                    </td>
                                    <td>
                                        {{ $customer->file == 0 ? "Trong nước" : "Quốc tế" }}
                                    </td>
                                    <td>
                                        <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                                            href="{{ route('customer.edit', $customer->id) }}">
                                           <i class="fas fa-pen"></i>
                                        </a>


                                        <form action="{{ route('customer.destroy', $customer->id) }}"  method="post">
                                            @csrf
                                            @method("DELETE")
                                            <button style="margin-top: 5px"
                                                class="dt-button buttons-copy btn btn-html5 btn-sm btn-danger submit_delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <nav aria-label="Page navigation">
                  <ul class="pagination modal-1">
                    {!!$customers->render('vendor.pagination.bootstrap-4',['elements' => $customers])!!}
                </ul>
                </nav>
            </div>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
