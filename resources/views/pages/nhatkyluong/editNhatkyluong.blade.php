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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Page JS Code -->
    <script src="{{ asset('js/pages/tables_datatables.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.4.0/cleave.min.js"></script>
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
        });
    </script>
@endsection

@section('content')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Cập nhật nhật ký lương <small
                        class="d-block d-sm-inline-block mt-2 mt-sm-0 font-size-base font-w400 text-muted">Plugin
                        Integration</small>
                </h1>
                <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-alt">
                        <li class="breadcrumb-item">Cập nhật nhật ký lương</li>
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
            <form style="width: 100%" action="{{ route('nhatkyluong.update', $nhatkyluong->id) }}" method="post">
                @csrf
                @method('put')
                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Lương tháng</label>
                        <input type="text" class="form-control" name="luong_thang" required
                            value="{{ $nhatkyluong->luong_thang }}" id="luong-thang" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('luong_thang')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Nhân viên</label>
                        <select name="nhanvien_id" class="form-control" required
                            value="{{ $nhatkyluong->nhanvien_id }}" id="">
                            <option value="{{ $nhatkyluong->nhanvien_id }}">{{ $nhatkyluong->nhanvien->ho_ten }}
                            </option>
                            @foreach ($nhanvien as $nv)
                                <option value="{{ $nv->id }}">{{ $nv->ho_ten }}</option>
                            @endforeach
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Trợ cấp quản lý</label>
                        <input type="text" class="form-control" name="tro_cap_quan_ly" required
                            value="{{ $nhatkyluong->tro_cap_quan_ly }}" id="tro-cap-quan-ly"
                            aria-describedby="emailHelp">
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
                        <label for="" class="form-label">Bảo hiểm</label>
                        <input type="text" class="form-control" name="bao_hiem" required
                            value="{{ $nhatkyluong->bao_hiem }}" id="bao-hiem" aria-describedby="emailHelp">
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
                        <label for="" class="form-label">Quỹ công đoàn</label>
                        <input type="text" class="form-control" name="quy_cong_doan" required
                            value="{{ $nhatkyluong->quy_cong_doan }}" id="quy-cong-doan"
                            aria-describedby="emailHelp">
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
                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Lương trung bình năm trước</label>
                        <input type="text" class="form-control" name="luong_tb_nam_truoc" required
                            value="{{ $nhatkyluong->luong_tb_nam_truoc }}" id="luong-tb-nam-truoc"
                            aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Ngày áp dụng</label>
                        <input type="date" class="form-control" name="ngay_ap_dung" required
                            value="{{ $nhatkyluong->ngay_ap_dung }}" id=""
                            aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Ngày kết thúc</label>
                        <input type="date" class="form-control" name="ngay_ket_thuc" required
                            value="{{ $nhatkyluong->ngay_ket_thuc }}" id=""
                            aria-describedby="emailHelp">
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
