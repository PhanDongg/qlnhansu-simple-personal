@extends('layouts.backend')

@section('css_before')
    <!-- Page JS Plugins CSS -->
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables/buttons-bs4/buttons.bootstrap4.min.css') }}">
@endsection

@section('js_after')
    <!-- Page JS Plugins -->
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.print.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.flash.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.colVis.min.js') }}"></script>

    <!-- Page JS Code -->
    <script src="{{ asset('js/pages/tables_datatables.js') }}"></script>
@endsection

@section('content')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Cập nhật lương tháng <small
                        class="d-block d-sm-inline-block mt-2 mt-sm-0 font-size-base font-w400 text-muted">Plugin
                        Integration</small>
                </h1>
                <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-alt">
                        <li class="breadcrumb-item">Cập nhật lương tháng</li>
                        <li class="breadcrumb-item" aria-current="page">
                            <a class="link-fx" href="">Plugin</a>
                        </li>
                    </ol>
                </nav>
            </div>
            <a href="{{url('/luongthang')}}" style="text-decoration: revert">Black</a>
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Info -->

        <!-- END Info -->

        <!-- Dynamic Table Full -->
        <div class="container">
            @if (Session::has('thanhcong'))
                <h2 style="color: blue">{{ Session::get('thanhcong') }}</h2>
            @endif
            <form style="width: 100%" action="{{route('luongthang.update', $luongthang->id)}}" method="post" >
                @csrf
                @method('put')
                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Nhân viên</label>
                        <select name="nhanvien_id" class="form-control"  required  value="{{$luongthang->nhanvien_id}}" id="" >
                            <option value="{{$luongthang->nhanvien_id}}">{{$luongthang->nhanvien->ho_ten}}</option>
                            @foreach($nhanvien as $nv)
                                <option  value="{{$nv->id}}">{{$nv->ho_ten}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tháng</label>
                        <input type="number" class="form-control" name="thang" required value="{{$luongthang->thang}}" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Năm</label>
                        <input type="number" class="form-control" name="nam" required value="{{$luongthang->nam}}" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tổng số ngày công trong tháng</label>
                        <input type="number" class="form-control" name="tong_ngay_cong" required  value="{{$dataluong->ngay_cong}}" id="exampleInputEmail1" aria-describedby="emailHelp">

                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày nghỉ phép có lương</label>
                        <input type="number" class="form-control" name="ngay_nghi_co_luong" required value="{{$dataluong->ngay_nghi_co_luong}}" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày nghỉ phép không nhận lương</label>
                        <input type="number" class="form-control" name="ngay_nghi_khong_luong" required value="{{$dataluong->ngay_nghi_khong_luong}}" id="exampleInputEmail1" aria-describedby="emailHelp">

                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Lương các ngày nghỉ phép có lương</label>
                        <input type="number" class="form-control" name="luong_nghi_phep" required value="{{$dataluong->luong_nghi_phep}}" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Hoa hồng quản lý dự án tháng 5(H1)</label>
                        <input type="number" class="form-control" name="hoa_hong_thang_5" required value="{{$dataluong->hoa_hong_thang_5}}" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Hoa hồng quản lý dự án tháng 6(H1)</label>
                        <input type="number" class="form-control" name="hoa_hong_thang_6" required value="{{$dataluong->hoa_hong_thang_6}}" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Thưởng kết quả làm việc trong kỳ làm việc trước(Th)</label>
                        <input type="number" class="form-control" name="thuong_ky_truoc" required value="{{$dataluong->thuong_ky_truoc}}" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Đã ứng</label>
                        <input type="number" class="form-control" name="da_ung" required value="{{$dataluong->da_ung}}" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>
                    <div class="col-lg-12">
                        <button type="submit" class="btn btn-primary ">Submit</button>
                    </div>
                </div>
            </form>

        </div>
        <!-- END Dynamic Table Full -->

        <!-- Dynamic Table with Export Buttons -->

        <!-- END Dynamic Table with Export Buttons -->
    </div>
    <!-- END Page Content -->
@endsection
