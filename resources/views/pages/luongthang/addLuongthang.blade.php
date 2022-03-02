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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.4.0/cleave.min.js"></script>
<script type="text/javascript">
window.onload = function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
<<<<<<< HEAD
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
            function getNV(thang = '', nam = '')
            {
                if(thang == ''){
                    thang = $('#thang').val();
                }
                if(nam == ''){
                    nam = $('#nam').val();
                }
                $.ajax({
                    type: "GET",
                    url: "{{ route('getLuong') }}",
                    data: {
                        thang: thang,
                        nam: nam,
                    },
                }).done(function(data) {
                    var html_option = '';
                    for(let i in data) {
                        html_option += '<option value="'+data[i].id+'">'+data[i].ho_ten+'</option>'
                    }

                    $('#nhanvien').empty().append(html_option);
                });
            }
            $('#thang').change(function() {

                var thang = $(this).children("option:selected").val();
                var nam = $('#nam').children("option:selected").val();
                if (thang == 1) {
                    $('#month-1').html(11);
                    $('#month-2').html(12);
=======
    });
}
</script>
<script type="text/javascript">
    $(document).ready(function () {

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
        $('#thang').change(function () {

            var thang = $(this).children("option:selected").val();
            if (thang == 1) {
                $('#month-1').html(11);
                $('#month-2').html(12);

            } else if (thang == 2) {
                $('#month-1').html(12);
                $('#month-2').html(thang - 1);
            } else {
                $('#month-1').html(thang - 2);
                $('#month-2').html(thang - 1);

            }
            loadEmployees();
        })
        $('#nam').change(function () {
            loadEmployees();
        });
>>>>>>> ae734c9756c7e9e9d7dfb6e46a793f0f5f49dd7a

        function loadEmployees() {
            var thang = $('#thang').val();
            var nam = $('#nam').val();
            console.log('thang', thang, 'nam', nam);
            $.ajax({
                type: "GET",
                url: "{{ route('getLuong') }}",
                data: {
                    thang: thang,
                    nam: nam,
                },
            }).done(function (data) {
                var html_option = '';
                if (!data) {
                    html_option = '<option value="">--Chọn nhân viên--</option>';
                } else {
                    data.forEach(function (item, index) {
                        html_option += '<option value="' + item.id + '">' + item.ho_ten + '</option>';
                    });
                    $('#nhanvien').html(html_option);
                }
<<<<<<< HEAD
                getNV(thang, nam);
            })

            $('#nam').change(function() {
                var thang = $('#thang').children("option:selected").val();
                var nam = $(this).children("option:selected").val();
                getNV(thang,nam);
            })
        });
    </script>
=======
            });
        }
    });
</script>
>>>>>>> ae734c9756c7e9e9d7dfb6e46a793f0f5f49dd7a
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
                Thêm lương tháng <small
                    class="d-block d-sm-inline-block mt-2 mt-sm-0 font-size-base font-w400 text-muted">Plugin
                    Integration</small>
            </h1>
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    <li class="breadcrumb-item">Thêm lương tháng</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="">Plugin</a>
                    </li>
                </ol>
            </nav>
        </div>
        <a href="{{ url('/luongthang') }}" style="text-decoration: revert">Black</a>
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
        <form style="width: 100%" action="{{ route('luongthang.store') }}" method="post">
            @csrf
            <div class="row">

                <div class="mb-3 col-lg-6">
                    <label for="exampleInputEmail1" class="form-label">Tháng</label>
                    <select name="thang" class="form-control" required value="{{ old('thang') }}" id="thang">
                        @for ($i = 0; $i <= 12; $i++)
                        <option value="{{$i}}" @if(Carbon::now()->month == $i) selected="selected" @endif>
                                {{$i}}
                    </option>
                    @endfor
                </select>
            </div>
            <div class="mb-3 col-lg-6">
                <label for="exampleInputEmail1" class="form-label">Hoa hồng quản lý dự án tháng <span
                        id="month-1"></span>(H1)</label>
                <input type="text" class="form-control" name="hoa_hong_thang_5" id="hoa-hong-h1" required
                       value="0" aria-de                                        scribedby="emailHelp">
            </div>

            <div class="mb-3 col-lg-6">
                <label for="exampleInputEmail1" class="form-label">Năm</label>
                <select name="nam" class="form-control" required value="{{ old('nam') }}" id="nam">
                    @for ($i = -2; $i <= 2; $i++)
                    <option value="{{Carbon::now()->year + $i}}" @if((Carbon::now()->year + $i) == Carbon::now()->year) selected="selected" @endif>
                            {{Carbon::now()->year + $i}}
                </option>
                @endfor
            </select>
        </div>
        <div class="mb-3 col-lg-6">
            <label for="exampleInputEmail1" class="form-label">Hoa hồng quản lý dự án tháng <span
                    id="month-2"></span> (H2)</label>
            <input type="text" class="form-control" name="hoa_hong_thang_6" id="hoa-hong-h2" required
                   value="0" aria-describedby="emailHelp">
        </div>
        <div class="mb-3 col-lg-6">
            <label for="exampleInputEmail1" class="form-label">Nhân viên</label>
            <select name="nhanvien_id" id="nhanvien" class="form-control" required>
                <option value="">--Chọn nhân viên--</option>
                @foreach ($employeeList as $item)
                    <option value="{{ $item->id }}">{{ $item->ho_ten }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3 col-lg-6">
            <label for="exampleInputEmail1" class="form-label">Thưởng kết quả làm việc trong kỳ làm việc
                trước(Th)</label>
            <input type="text" class="form-control" name="thuong_ky_truoc" id="thuong-ki-truoc" required
                   value="0" aria-describedby="emailHelp">
        </div>
        <div class="mb-3 col-lg-6">
            <label for="exampleInputEmail1" class="form-label">Tổng số ngày công trong tháng</label>
            <input type="number" class="form-control" name="tong_ngay_cong" required
                   value="{{ old('ngay_cong') }}" aria-describedby="emailHelp">
        </div>
        <div class="mb-3 col-lg-6">
            <label for="exampleInputEmail1" class="form-label">Đã ứng</label>
            <input type="text" class="form-control" name="da_ung" id="da-ung" required value="0"
                   aria-describedby="emailHelp">
        </div>
        <div class="mb-3 col-lg-6">
            <label for="exampleInputEmail1" class="form-label">Ngày nghỉ phép có lương</label>
            <input type="number" class="form-control" name="ngay_nghi_co_luong" required value="0"
                   aria-describedby="emailHelp">
        </div>
        <div class="mb-3 col-lg-6">
            <label for="exampleInputEmail1" class="form-label">Ngày nghỉ phép không nhận lương</label>
            <input type="text" class="form-control" name="ngay_nghi_khong_luong" required value="0"
                   aria-describedby="emailHelp">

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
