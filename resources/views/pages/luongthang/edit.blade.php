@extends('layouts.backend')

@section('css_before')
    <!-- Page JS Plugins CSS -->
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables/buttons-bs4/buttons.bootstrap4.min.css') }}">
@endsection

@section('js_after')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.4.0/cleave.min.js"></script>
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
            new Cleave('#hoa-hong-h1', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
            new Cleave('#hoa-hong-h2', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
            new Cleave('#thuong-ki-truoc', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
            new Cleave('#da-ung', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });

            $('#thang').change(function() {
                loadEmployees();
                changeTitleMonthYear();
                loadNumber();
            })
            $('#nam').change(function() {
                loadEmployees();
                changeTitleMonthYear();
                loadNumber();
            });
            $('#nhanvien').change(function() {
                loadNumber();
            });

            function changeTitleMonthYear() {
                var nam = $('#nam').val();
                var thang = $('#thang').val();
                if (thang == 1) {
                    $('#month-1').html("[11/" + (nam - 1) + "]");
                    $('#month-2').html("[12/" + (nam - 1) + "]");

                } else if (thang == 2) {
                    $('#month-1').html("[12/" + (nam - 1) + "]");
                    $('#month-2').html("[" + (thang - 1) + "/" + nam + "]");
                } else {
                    $('#month-1').html("[" + (thang - 2) + "/" + nam + "]");
                    $('#month-2').html("[" + (thang - 1) + "/" + nam + "]");

                }
            }
            //Hiển thi mặc định title
            changeTitleMonthYear();

            function loadEmployees() {
                var thang = $('#thang').val();
                var nam = $('#nam').val();
                console.log('thang', thang, 'nam', nam,'nhanvien', nhanvien);
                $.ajax({
                    type: "GET",
                    url: "{{ route('getLuong') }}",
                    data: {
                        thang: thang,
                        nam: nam,
                    },
                }).done(function(data) {
                    var html_option = '';
                    if (!data) {
                        html_option = '<option value="">--Chọn nhân viên--</option>';
                    } else {
                        data.forEach(function(item, index) {
                            html_option += '<option value="' + item.id + '">' + item.ho_ten +
                                '</option>';
                        });
                        $('#nhanvien').html(html_option);
                    }
                })
            };
            function loadNumber() {
                var thang = $('#thang').val();
                var nam = $('#nam').val();
                var nhanvien = $('#nhanvien').val();
                $.ajax({
                    type: "GET",
                    url: "{{ route('getNumber') }}",
                    data: {
                        thang: thang,
                        nam: nam,
                        nhanvien: nhanvien,
                    },
                }).done(function(data) {
                    if(data) {
                        $('#nghi_phep_co_luong').val(data[0]);
                        $('#nghi_phep_khong_luong').val(data[1]);
                    }
                })
            };
            // loadNumber();
        });
    </script>
@endsection

@section('content')
    <!-- Hero -->
    <?php
    use Carbon\Carbon;
    ?>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Cập nhật lương tháng
                </h1>
            </div>
            <a href="{{ url('admin/luongthang') }}" style="text-decoration: revert">Black</a>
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
                <h3 style="color: blue; font-size: 15px !important;">{{ Session::get('thanhcong') }}</h3>
            @endif
            @if (Session::has('thatbai'))
                <h3 style="color: red; font-size: 15px !important;">{{ Session::get('thatbai') }}</h3>
            @endif
            <form style="width: 100%" action="{{ route('luongthang.update', $luongthang->id) }}" method="post">
                @csrf
                @method('put')
                <div class="row">

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tháng</label>
                        <select name="thang" class="form-control" required value="{{ old('thang') }}" id="thang">
                            <option value="{{ $luongthang->thang }}">{{ $luongthang->thang }}</option>
                            <option value=""></option>
                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" @if (Carbon::now()->month == $i)  @endif>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Hoa hồng quản lý dự án tháng <span
                                id="month-1"></span>(H1)</label>
                        <input type="text" class="form-control" name="hoa_hong_thang_5" id="hoa-hong-h1" required
                            value="{{ $dataluong->hoa_hong_thang_5 }}" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Năm</label>
                        <select name="nam" class="form-control" required value="{{ $luongthang->nam }}" id="nam">
                            <option value="{{ $luongthang->nam }}">{{ $luongthang->nam }}</option>
                            <option value=""></option>
                            @for ($i = -2; $i <= 2; $i++)
                                <option value="{{ Carbon::now()->year + $i }}"
                                    @if (Carbon::now()->year + $i == Carbon::now()->year) selected="selected" @endif>
                                    {{ Carbon::now()->year + $i }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Hoa hồng quản lý dự án tháng <span
                                id="month-2"></span> (H2)</label>
                        <input type="text" class="form-control" name="hoa_hong_thang_6" id="hoa-hong-h2" required
                            value="{{ $dataluong->hoa_hong_thang_6 }}" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Nhân viên</label>
                        <select name="nhanvien_id" class="form-control" required
                            value="{{ $luongthang->nhanvien->ho_ten }}" id="nhanvien">
                            <option value="{{ $luongthang->nhanvien_id }}">{{ $luongthang->nhanvien->ho_ten }}
                            </option>
                            <option value=""></option>
                            @foreach ($nhanvien as $nv)
                                <option value="{{ $nv->id }}">{{ $nv->ho_ten }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Thưởng kết quả làm việc trong kỳ làm việc
                            trước(Th)</label>
                        <input type="text" class="form-control" name="thuong_ky_truoc" id="thuong-ki-truoc" required
                            value="{{ $dataluong->thuong_ky_truoc }}" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tổng số ngày công trong tháng</label>
                        <input type="number" class="form-control" name="tong_ngay_cong" required
                            value="{{ $dataluong->ngay_cong }}" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Đã ứng</label>
                        <input type="text" class="form-control" name="da_ung" id="da-ung" required
                            value="{{ $dataluong->da_ung }}" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày nghỉ phép có lương</label>
                        <input type="number" id="nghi_phep_co_luong" class="form-control" name="ngay_nghi_co_luong" required
                            value="{{ $dataluong->ngay_nghi_co_luong }}" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày nghỉ phép không nhận lương</label>
                        <input type="text" id="nghi_phep_khong_luong" class="form-control" name="ngay_nghi_khong_luong" required
                            value="{{ $dataluong->ngay_nghi_khong_luong }}" aria-describedby="emailHelp">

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
