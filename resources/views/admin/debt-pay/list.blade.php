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

            var timeout = null;

            $('#search_name').keyup(function (e) {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    let query = $(this).val();
                    console.log(query);
                    var _token = $('input[name="_token"]').val();
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                        type: 'POST',
                        url: '{{ route('searchAjax') }}',
                        dataType: 'text',
                        data: {
                            _token:_token,
                            query:query,
                        },
                        success: function (response) {
                            const result = JSON.parse(response)
                            // convert JSON to javascript object
                            console.log(response)
                            result.map(element => {
                                console.log(element)
                            });

                        }
                    });
                }, 100);
            });

            $('.submit_delete').click(function (e) {
                e.preventDefault();
                var form = $(this).closest("form");
                Swal.fire({
                title: 'Bạn có chắc chắn muốn xóa bản ghi này?',
                text: "Bạn không thể hoàn tác hành động của mình!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Có! Hãy xóa nó.'
                }).then((result) => {
                if (result.isConfirmed) {
                   form.submit()
                }
                })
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
                    Danh sách trả nợ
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
                     <form action="{{ route('debt-pay.index') }}" class="tree-most" method="GET" ">
                        {{-- @csrf --}}
                        <div class="orderby-wrapper">
                            <div class="row">
                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                    <div class="form-group">
                                        <label for="">Tên khách hàng</label><br>
                                        <input type="text" class="orderby form-control" list="datalist-customer" value="{{ old('search_name',request()->search_name) }}" id="search_name" name="search_name"
                                            placeholder="Nhập tên khách hàng">
                                            <datalist id="datalist-customer">
                                            </datalist>
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                    <div class="form-group">
                                        <label for="">Hình thức thanh toán</label><br>
                                        <select name="search_pay_type" id="potential" class="orderby form-control" ">
                                            <option @if( old('search_pay_type',request()->search_pay_type) == null) selected @endif value="">---Lựa chọn hình thức thanh toán ---</option>
                                            <option @if( old('search_pay_type',request()->search_pay_type) != null && old('search_pay_type',request()->search_pay_type) == 0) selected @endif value="0">Trực tiếp</option>
                                            <option @if(old('search_pay_type',request()->search_pay_type) == 1) selected @endif value="1">Trực tuyến</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                    <div class="form-group">
                                        <label for="">Ngày thanh toán</label><br>
                                        <input type="date" value="{{ old('search_pay_date',request()->search_pay_date) }}" class="orderby form-control" name="search_pay_date">
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                    <div class="orderby-wrapper__item">

                                            <button class="btn-primary button mr-2" id="submit"><i class="fas fa-search"></i> <span>Tìm kiếm</span></button>
                                            <a href="{{route('debt-pay.index')}}" class="button btn-secondary mr-2" style="display: inline-block; padding: 3px 8px" id="reset"><i
                                                    class="fas fa-sync-alt"></i> <span>Trở về</span></a>
                                            <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary btn-add mr-2" href="{{ route('debt-pay.create') }}">
                                                <i class="fas fa-plus"></i>
                                            </a>

                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4  orderby-wrapper__none">

                                    <div style="height: 100%; display: flex; align-items: center">
                                    <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary" href="{{ route('debt-pay.create') }}">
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
                @if (Session::has('process_success'))
                    <script>
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: 'Duyệt thành công',
                            showConfirmButton: false,
                            timer: 1500
                            })
                    </script>
                @endif
                @if (Session::has('process_error'))
                    <script>
                        Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Duyệt thất bại!',
                        footer: '<a href="">Đi đến trang trợ giúp.</a>'
                        })
                    </script>
                @endif
                @if (Session::has('shared'))
                    <script>
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: 'Phân bổ thành công',
                            showConfirmButton: false,
                            timer: 1500
                            })
                    </script>
                @endif
                @if (Session::has('shared_not'))
                    <script>
                        Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Phân bổ thất bại!',
                        footer: '<a href="">Đi đến trang trợ giúp.</a>'
                        })
                    </script>
                @endif
                @if (Session::has('not_exist'))
                    <script>
                        Swal.fire({
                        icon: 'info',
                        title: 'Done!',
                        text: 'Các khoản nợ đã được thanh toán.',
                        footer: '<a href="{{route()}}">Xem chi tiết</a>'
                        })
                    </script>
                @endif
                @if (Session::has('exist'))
                    <script>
                        Swal.fire({
                        icon: 'info',
                        title: 'Used',
                        text: 'Bản ghi này đang được sử dụng',
                        })
                    </script>
                @endif
            </div>

            <div class="block-content ">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter ">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Tên khách hàng</th>
                                <th>Số tiền</th>
                                <th>Đã phân bổ</th>
                                <th>Hình thức</th>
                                <th>Ngày trả</th>
                                <th>Ghi chú</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($list_pay as $index => $pay)
                                <tr>
                                    <td class="text-center">{{ number_format($index + 1) }}</td>

                                    <td class="">
                                        {{ $pay->name }}
                                    </td>
                                    <td class="d-none d-sm-table-cell">
                                      {{ number_format($pay->money) . " VND"}}
                                    </td>
                                    <td class="d-none d-sm-table-cell">
                                      {{ number_format($pay->total_share) . " VND" }}
                                    </td>
                                    <td>
                                        {{ $pay->pay_type == 1 ? 'Trực tuyến' : 'Trực tiếp' }}
                                    </td>
                                    <td>
                                        {{$pay->pay_date}}
                                    </td>
                                    <td>
                                        {{ $pay->note }}
                                    </td>
                                    <td>
                                        {{ $pay->status == 0 ? "Chưa duyệt" : "Đã duyệt" }}
                                    </td>

                                    <td>
                                        <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-success"
                                            href="{{ route('quickUpdate', $pay->id) }}" title="Duyệt">
                                            <i class="fas fa-check"></i>
                                        </a>

                                        @if($pay->status == 1 && $pay->money- $pay->total_share != 0 )
                                        <form action="{{route('payment.store', ['debt_pay_id'=> $pay->id, 'customer_id'=> $pay->customer_id] )}}" method="POST">
                                            @csrf
                                            <button class="dt-button buttons-copy btn btn-html5 btn-sm btn-warning" title="Phân bổ">
                                                <i class="fas fa-share-alt"></i>
                                            </button>
                                        </form>
                                        @endif

                                        <button class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                                            href="{{ route('debt-pay.edit', $pay->id) }}"  title="Sửa">
                                           <i class="fas fa-pen"></i>
                                        </button>

                                        <form action="{{ route('debt-pay.destroy', $pay->id)}}" method="post">
                                            @csrf
                                            <input name="_method" type="hidden" value="DELETE">
                                            <button type="submit"
                                                class="dt-button buttons-copy btn btn-html5 btn-sm btn-danger submit_delete"
                                                data-toggle="tooltip" title="Xóa"
                                                style="margin-top: 5px;width: 40px; height: 32px;">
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
                    {!!$list_pay->render('vendor.pagination.bootstrap-4',['elements' => $list_pay])!!}
                </ul>
                </nav>
            </div>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
