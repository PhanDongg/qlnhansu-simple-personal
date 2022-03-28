@extends('layouts.backend')

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Thêm ngày nghỉ
                </h1>

            </div>
            <a href="{{ url('admin/timekeep') }}" style="text-decoration: revert">Black</a>
            @if (Session::has('success'))
                <h3 style="color: blue; font-size: 15px !important; text-align: center">{{ Session::get('success') }}</h3>
            @endif
            @if (Session::has('errors'))
                <h3 style="color: red; font-size: 15px !important;text-align: center">{{ Session::get('errors') }}</h3>
            @endif
        </div>

    </div>
    <div class="content">

        <div class="block block-rounded">
            <div class="block-content block-content-full">
                <form action="{{ route('timekeep.store') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="row push">
                        <div class="col-lg-4"></div>
                        <div class="col-lg-8 col-xl-5">
                            <div class="form-group">
                                <label for="example-text-input">Nhân viên <span class="text-danger">*</span></label>
                                <select name="employee_id" id="employee" required class="form-control" required>
                                    <option value="">--Chọn nhân viên--</option>
                                    @foreach ($employee as $emp)
                                        <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="example-text-input">Thời gian nghỉ <span class="text-danger">*</span></label>
                                <input type="date" required
                                    class="form-control @error('break_time') is-invalid @enderror"
                                    id="example-text-input" name="break_time" placeholder="Thời gian nghỉ"
                                    value="{{$todayDate }}">
                                    {{-- <?php
                                dd($todayDate);
                                    ?> --}}
                                @error('break_time')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="example-email-input">Số ngày nghỉ <span class="text-danger">*</span></label>
                                <input type="text" required class="form-control @error('number_days_off') is-invalid @enderror"
                                    id="example-email-input" name="number_days_off" placeholder="Số ngày nghỉ"
                                    value="{{ old('number_days_off') }}">
                                @error('number_days_off')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Chỉ chế độ thai sản <span class="text-danger">*</span></label>
                                <select class="custom-select @error('maternity') is-invalid @enderror" required
                                    id="example-select-custom" name="maternity">
                                    <option value="">--Chọn chế độ--</option>
                                    <option value="yes">yes</option>
                                    <option value="no" selected >no</option>
                                </select>
                                @error('maternity')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="example-email-input">Lí do nghỉ <span class="text-danger">*</span></label>
                                <input type="text" required class="form-control @error('reason_for_leave') is-invalid @enderror"
                                    id="example-email-input" name="reason_for_leave" placeholder="Lí do nghỉ"
                                    value="{{ old('reason_for_leave') }}">
                                @error('reason_for_leave')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row items-push">
                        <div class="col-lg-7 offset-lg-4">
                            <button type="submit" class="btn btn-alt-primary">Thêm mới</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
