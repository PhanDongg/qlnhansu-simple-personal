@extends('layouts.backend')

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Cập nhật ngày nghỉ
                </h1>
            </div>
            <a href="{{ url('admin/chamcong') }}" style="text-decoration: revert">Black</a>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content block-content-full">
                @if (Session::has('thanhcong'))
                    <h3 style="color: blue; font-size: 15px !important;">{{ Session::get('thanhcong') }}</h3>
                @endif
                @if (Session::has('thatbai'))
                    <h3 style="color: red; font-size: 15px !important;">{{ Session::get('thatbai') }}</h3>
                @endif
                <form action="{{ route('chamcong.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="row push">
                        <div class="col-lg-4"></div>
                        <div class="col-lg-8 col-xl-5">
                            <div class="form-group">
                                <label for="example-text-input">Nhân viên <span class="text-danger">*</span></label>
                                <select name="nhanvien_id" id="nhanvien" required class="form-control" required>
                                    <option value="{{ $item->nhanvien_id }}">{{ $item->nhanvien->ho_ten }}</option>
                                    <option value="">--Chọn nhân viên--</option>
                                    @foreach ($nhanviens as $nv)
                                        <option value="{{ $nv->id }}">{{ $nv->ho_ten }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="example-text-input">Thời gian nghỉ <span class="text-danger">*</span></label>
                                <input type="date" required
                                    class="form-control @error('thoi_gian_nghi') is-invalid @enderror"
                                    id="example-text-input" name="thoi_gian_nghi" placeholder="Thời gian nghỉ"
                                    value="{{ old('thoi_gian_nghi', $item->thoi_gian_nghi) }}">
                                @error('thoi_gian_nghi')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="example-email-input">Số ngày nghỉ <span class="text-danger">*</span></label>
                                <input type="text" required class="form-control @error('so_ngay_nghi') is-invalid @enderror"
                                    id="example-email-input" name="so_ngay_nghi" placeholder="Số ngày nghỉ"
                                    value="{{ old('so_ngay_nghi', $item->so_ngay_nghi) }}">
                                @error('so_ngay_nghi')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Chỉ chế độ thai sản <span class="text-danger">*</span></label>
                                <select class="custom-select @error('che_do_thai_san') is-invalid @enderror" required
                                    id="example-select-custom" name="che_do_thai_san">
                                    <option value="{{$item->che_do_thai_san}}">{{$item->che_do_thai_san}}</option>
                                    <option value="">--Chọn chế độ--</option>
                                    <option value="có">Có</option>
                                    <option value="không">Không</option>
                                </select>
                                @error('che_do_thai_san')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="example-email-input">Lí do nghỉ <span class="text-danger">*</span></label>
                                <input type="text" required class="form-control @error('li_do_nghi') is-invalid @enderror"
                                    id="example-email-input" name="li_do_nghi" placeholder="Lí do nghỉ"
                                    value="{{ old('li_do_nghi', $item->li_do_nghi) }}">
                                @error('li_do_nghi')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row items-push">
                        <div class="col-lg-7 offset-lg-4">
                            <button type="submit" class="btn btn-alt-primary">Cập nhật</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
