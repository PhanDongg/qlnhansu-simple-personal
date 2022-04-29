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

            $('.submit_delete').click(function (e) {
            e.preventDefault();
            var form = $(this).closest("form");
            submitDelete(form)
            // this function in /assets/js/functions/confirmDelete.js
            });
        });
    </script>
@endsection


@section('content')
    <!-- Hero -->
    {{-- @dd($list_pays); --}}
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Nhật kí trả nợ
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
                    <h2>
                        Tên khách hàng: <span style="color: red">{{ $list_pays->first()->debt->customer->name }}</span>
                    </h2>
                    <h3>
                        Tên mặt hàng: <span style="color: red">{{ $list_pays->first()->debt->product_name }}</span>
                    </h3>
                    <h4>
                        Tổng số tiền nợ: <span style="color: red">{{  number_format($list_pays->first()->debt->total_price). " VNĐ" }}</span>
                    </h4>
                    <h5>
                        Trạng thái trả: {!! $list_pays->first()->debt->paid == 0 ? '<span class="badge badge-warning"> Chưa hoàn thành</span>' : '<span class="badge badge-success"> Đã hoàn thành</span>' !!}
                    </h5>
                    <h6>
                        Ngày mua:  <span style="color: red">{{ $list_pays->first()->debt->start_date }}</span>
                    </h6>
                    <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary" href="{{route('debt.index')}}">
                        Trở về
                        <i class="fas fa-undo"></i>
                    </a>
                </div>
            </div>

            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" style="padding: 0px 20px">
                @if (Session::has('success'))
                    <script>
                        alert('Xóa bản ghi thành công');
                    </script>
                @endif
                @if (Session::has('fail'))
                    <script>
                        alert('Xóa bản ghi thất bại');
                    </script>
                @endif
            </div>

            <div class="block-content ">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter ">
                        <thead>
                            <tr>
                                <th class="text-center">Lần</th>
                                <th>Số tiền đã trả</th>
                                <th>Hình thức thanh toán</th>
                                <th>Ngày trả</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($list_pays as $index => $payment)
                                <tr>
                                    <td class="text-center"> Lần trả {{ number_format($index + 1) }}</td>

                                    <td>
                                        {{ number_format($payment->money)." VNĐ" }}
                                    </td>

                                    <td>
                                        {{ $payment->debtPay->pay_type == 1 ? "Thanh toán trực tuyến" : "Thanh toán trực tiếp" }}
                                    </td>

                                    <td>
                                        {{ $payment->date_log }}
                                    </td>

                                    <td>
                                        <form action="{{ route('payment.destroy', $payment->id) }}" method="post">
                                            @csrf
                                            @method("DELETE")
                                            <button type="submit" class="dt-button buttons-copy btn btn-html5 btn-sm btn-danger submit_delete" >
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection

