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
            new Cleave('#luong-thang', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
            new Cleave('#tro-cap-quan-ly', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
            new Cleave('#quy-cong-doan', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
            new Cleave('#bao-hiem', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
            new Cleave('#luong_tb_nam_truoc', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });

            $('#ngay-ap-dung').change(function() {
                loadEmployees();
            })
            $('#ngay-ket-thuc').change(function() {
                loadEmployees();
            });

            function loadEmployees() {
                var ngay_ap_dung = $('#ngay-ap-dung').val();
                var ngay_ket_thuc = $('#ngay-ket-thuc').val();

                // $('#month-1').html('[' +thang+ ' / '+nam+']');
                $.ajax({
                    type: "GET",
                    url: "{{ route('getNhanVien') }}",
                    data: {
                        ngay_ap_dung: ngay_ap_dung,
                        ngay_ket_thuc: ngay_ket_thuc,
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
        });
    </script>
@endsection

@section('content')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Thêm nhật ký lương
                </h1>
                <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-alt">
                        <li class="breadcrumb-item">Thêm nhật ký lương</li>
                        <li class="breadcrumb-item" aria-current="page">
                            <a class="link-fx" href="">Plugin</a>
                        </li>
                    </ol>
                </nav>
            </div>
            <a href="{{ url('/nhatkyluong') }}" style="text-decoration: revert">Black</a>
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
            <form style="width: 100%" action="{{ route('nhatkyluong.store') }}" method="post">
                @csrf
                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày áp dụng</label>
                        <input type="date" class="form-control" id="ngay-ap-dung" tabindex="1" name="ngay_ap_dung" required
                            value="{{ old('ngay_ap_dung') }}" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Trợ cấp quản lý</label>
                        <input type="text" class="form-control" tabindex="5" id="tro-cap-quan-ly" name="tro_cap_quan_ly"
                            required value="{{ old('tro_cap_quan_ly') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <div id="emailHelp" class="form-text">
                                <span style="color: red">
                                    @error('tro_cap_quan_ly')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày kết thúc</label>
                        <input type="date" class="form-control" id="ngay-ket-thuc" tabindex="2" name="ngay_ket_thuc" required
                            value="{{ old('ngay_ket_thuc') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <div id="emailHelp" class="form-text">
                                <span style="color: red">
                                    @error('ngay_ket_thuc')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Lương trung bình năm trước</label>
                        <input type="text" class="form-control" tabindex="6" id="luong_tb_nam_truoc"
                            name="luong_tb_nam_truoc" required value="0" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Nhân viên</label>
                        <select name="nhanvien_id"  class="form-control" tabindex="3" required
                            value="{{ old('nhanvien_id') }}" id="nhanvien">
                            <option value="">--Chọn nhân viên--</option>
                            @foreach ($employeeList as $item)
                                <option value="{{ $item->id }}">{{ $item->ho_ten }}</option>
                            @endforeach

                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Bảo hiểm</label>
                        <input type="text" class="form-control" tabindex="7" id="bao-hiem" name="bao_hiem" required
                            value="0" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <div id="emailHelp" class="form-text">
                                <span style="color: red">
                                    @error('bao_hiem')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Lương tháng</label>
                        <input type="text" class="form-control" tabindex="4" id="luong-thang" name="luong_thang" required
                            value="{{ old('luong_thang') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('luong_thang')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Quỹ công đoàn</label>
                        <input type="text" class="form-control" tabindex="8" id="quy-cong-doan" name="quy_cong_doan"
                            required value="50000" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <div id="emailHelp" class="form-text">
                                <span style="color: red">
                                    @error('quy_cong_doan')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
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
