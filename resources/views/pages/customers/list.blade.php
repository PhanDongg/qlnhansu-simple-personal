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
                    Customers List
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
                <div class="">

                    <form action="{{ route('customer.index') }}" class="tree-most" method="get">
                        @csrf
                        <div class="orderby-wrapper">
                            <label for="">Từ khóa:</label>
                            <input type="text" class="orderby" id="search-key" value="{{ request()->name }}" name="search_key"
                                placeholder="Nhập từ khóa tìm kiếm">
                            <label for="">Tìm kiến theo:</label>
                            <select name="search_for" id="search_for" class="orderby" style="height: 30px">
                                <option value="name">Tên</option>
                                <option value="phone">Số điện thoại</option>
                            </select>

                            <label for="">Khách hàng tiềm năng:</label>
                            <select name="potential" id="potential" class="orderby" style="height: 30px">
                                <option value="1">Có tiềm năng</option>
                                <option value="0">Không tiềm năng</option>
                            </select>

                            <label for="">Tệp khách hàng:</label>
                            <select name="file" id="file" class="orderby" style="height: 30px">
                                <option value="0">Trong nước</option>
                                <option value="1">Quốc tế</option>
                            </select>
                            <button class="btn-primary ml-2" id="submit"><i class="fas fa-search"></i> Tìm kiếm</button>
                            <a href="{{route('customer.index')}}" class="btn-secondary ml-2" style="display: inline-block; padding: 3px 8px" id="reset"><i
                                    class="fas fa-sync-alt"></i> Reset</a>
                        </div>
                    </form>
                </div>
                <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary" href="{{ route('customer.create') }}">
                    Thêm
                </a>
            </div>
            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" style="padding: 0px 20px">
                @if (Session::has('thanhcong'))
                    <h3 style="color: blue; font-size: 15px !important;">{{ Session::get('thanhcong') }}</h3>
                @endif
                @if (Session::has('thatbai'))
                    <h3 style="color: red; font-size: 15px !important;">{{ Session::get('thatbai') }}</h3>
                @endif
            </div>
            <div class="block-content ">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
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
                        @foreach ($customers as $customer)
                            <tr>
                                <td class="text-center">{{ $customer->id }}</td>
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
                                        Edit
                                    </a>
                                    <form action="{{ route('customer.destroy', $customer->id) }}" method="post">
                                        @csrf
                                        @method("DELETE")
                                        <button style="margin-top: 5px" type="submit"
                                            class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary">
                                            Delete
                                        </button>
                                    </form>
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
