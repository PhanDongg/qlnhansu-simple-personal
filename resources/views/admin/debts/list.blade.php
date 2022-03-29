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
        });
    </script>
@endsection


@section('content')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Danh sách công nợ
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

                    <form action="{{route('debt-search')}}" class="tree-most" method="post" >
                        @csrf
                        <div class="orderby-wrapper">
                            <div class="row">

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
                                    <div class="form-group">
                                        <label for="">Tên khách hàng:</label> <br>
                                        <select name="search_customer" id="customer" class="orderby form-control">
                                            @foreach ($customers as $customer )
                                            <option value="{{$customer->id}}">{{$customer->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
                                    <div class="form-group">
                                        <label for="">Hình thức thanh toán:</label> <br>
                                        <select name="search_pay_type" id="potential" class="orderby form-control" >
                                            <option value="0">Trọn gói</option>
                                            <option value="1">Theo tháng</option>
                                            <option value="2">Theo quý</option>
                                            <option value="3">Theo năm</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
                                    <div class="form-group">
                                        <label for="">Ngày mua</label><br>
                                        <input type="date" class="orderby form-control" id="" value="" name="search_start_date">
                                    </div>
                                </div>
                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
                                    <div class="form-group">
                                        <label for="">Ngày kết thúc</label><br>
                                        <input type="date" class="orderby form-control" id="" value="" name="search_end_date">
                                    </div>
                                </div>
                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
                                    <div class="form-group">
                                        <label for="">Trạng thái</label> <br>
                                        <select name="search_status" id="potential" class="orderby form-control">
                                            <option value="0">Đóng</option>
                                            <option value="1">Mở</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
                                    <div class="orderby-wrapper__item" >
                                        <button class="btn-primary button mr-2" id="submit" type="submit"><i class="fas fa-search"></i> <span>Tìm kiếm</span></button>
                                        <a href="{{route('debt.index')}}" class="button btn-secondary mr-2" style="display: inline-block; padding: 3px 8px" id="reset"><i
                                                class="fas fa-sync-alt"></i> <span>Trở lại</span></a>
                                        <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary  btn-add mr-2" href="{{ route('debt.create') }}">
                                            <i class="fas fa-plus"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2 orderby-wrapper__none">
                                    <div class="orderby-wrapper__item">
                                        <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary" href="{{ route('debt.create') }}">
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
                    <h3 style="color: blue; font-size: 15px !important;">{{ Session::get('success') }}</h3>
                @endif
                @if (Session::has('fail'))
                    <h3 style="color: red; font-size: 15px !important;">{{ Session::get('fail') }}</h3>
                @endif
            </div>
            <div class="block-content ">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter ">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Tên khách hàng</th>
                                <th>Tên mặt hàng</th>
                                <th>Tổng số tiền</th>
                                <th>Hình thức thanh toán</th>
                                <th>Ngày mua</th>
                                <th>Ngày kết thúc</th>
                                <th>Ghi chú</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($debts as $debt)
                                <tr>
                                    <td class="text-center">{{ $debt->id }}</td>
                                    <td class="">
                                        {{ $debt->customer->name }}
                                    </td>
                                    <td class="d-none d-sm-table-cell">
                                        {{ $debt->product_name }}
                                    </td>
                                    <td>
                                        {{ $debt->total_price }}
                                    </td>
                                    <td>
                                        @if($debt->pay_type  == '0') Trọn gói @endif
                                        @if($debt->pay_type  == '1') Theo quý @endif
                                        @if($debt->pay_type  == '2') Theo tháng @endif
                                        @if($debt->pay_type  == '3') Theo năm @endif
                                    </td>
                                    <td>
                                        {{ $debt->start_date }}
                                    </td>
                                    <td>
                                        {{ $debt->end_date }}
                                    </td>
                                    <td>
                                        {{ $debt->note }}
                                    </td>
                                    <td>
                                        {{ $debt->status == "0" ? "Đóng" : "Mở" }}
                                    </td>
                                    <td>

                                            <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary table-btn"
                                                href="{{ route('debt.edit', $debt->id) }}">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <form action="{{ route('debt.destroy', $debt->id) }}" method="post">
                                                @csrf
                                                @method("DELETE")
                                                <button style="margin-top: 5px" type="submit"
                                                    class="dt-button buttons-copy btn btn-html5 btn-sm btn-danger table-btn">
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
                    {!!$debts->render('vendor.pagination.bootstrap-4',['elements' => $debts])!!}
                </ul>
                </nav>
            </div>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
