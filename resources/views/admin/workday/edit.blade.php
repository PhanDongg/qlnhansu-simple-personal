@extends('layouts.backend')

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Cập nhật ngày công
                </h1>
            </div>
            <a href="{{ url('admin/workday') }}" style="text-decoration: revert">Black</a>
            @if (Session::has('success'))
                <h3 style="color: blue; font-size: 15px !important;">{{ Session::get('success') }}</h3>
            @endif
            @if (Session::has('error'))
                <h3 style="color: red; font-size: 15px !important;">{{ Session::get('error') }}</h3>
            @endif
        </div>

    </div>
    <div class="content">
        <?php

        use Carbon\Carbon;
        ?>
        <div class="block block-rounded">
            <div class="block-content block-content-full">
                <form action="{{ route('workday.update') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="row push">
                        <div class="col-lg-4"></div>
                        <div class="col-lg-8 col-xl-5">
                            <div class="form-group">
                                <label for="example-text-input">Tuần<span class="text-danger">*</span></label>
                                <select name="week" class="form-control" required value="{{ old('week') }}" id="week">
                                    <option value="">--Chọn tuần--</option>
                                    @for ($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}"
                                            @if (Carbon::now()->week == $i) selected="selected" @endif>
                                            {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="example-text-input">Tháng<span class="text-danger">*</span></label>
                                <select name="month" class="form-control" required value="{{ old('month') }}"
                                    id="month">
                                    <option value="">--Chọn tháng--</option>
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}"
                                            @if (Carbon::now()->month == $i) selected="selected" @endif>
                                            {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="example-email-input">Năm <span class="text-danger">*</span></label>
                                <select name="year" tabindex="2" class="form-control" required
                                    value="{{ old('year') }}" id="year">
                                    <option value="">--Chọn năm--</option>
                                    @for ($i = -2; $i <= 2; $i++)
                                        <option value="{{ Carbon::now()->year + $i }}"
                                            @if (Carbon::now()->year + $i == Carbon::now()->year) selected="selected" @endif>
                                            {{ Carbon::now()->year + $i }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="example-email-input">Ngày bắt đầu <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="applicable_date" tabindex="1"
                                    name="applicable_date" value="{{ old('applicable_date') }}"
                                    aria-describedby="emailHelp">
                                <div id="emailHelp" class="form-text">
                                    <div id="emailHelp" class="form-text">
                                        <span style="color: red">
                                            @error('applicable_date')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="example-email-input">Ngày kết thúc<span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="end_date" tabindex="2" name="end_date"
                                    required value="{{ old('end_date ') }}" aria-describedby="emailHelp">
                                <div id="emailHelp" class="form-text">
                                    <div id="emailHelp" class="form-text">
                                        <span style="color: red">
                                            @error('end_date')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="">Số ngày <span class="text-danger">*</span></label>
                                <input type="text" required class="form-control " id="" name="number_day"
                                    value="{{ old('number_day') }}">
                                @error('number_day')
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
