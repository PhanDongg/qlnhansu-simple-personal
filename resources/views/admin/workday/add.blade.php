@extends('layouts.backend')
@section('js_after')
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
            $('#applicable_date').datepicker({
                dateFormat: "dd/mm/yy",
                autoclose: true,
                keyboardNavigation: false,
                todayHighlight: true,
                changeMonth: true,
                changeYear: true
            });
            $('#applicable_date').keydown(false);

            $('#end_date').datepicker({
                dateFormat: "dd/mm/yy",
                autoclose: true,
                keyboardNavigation: false,
                todayHighlight: true,
                changeMonth: true,
                changeYear: true
            });
            $('#end_date').keydown(false);


            $('#applicable_date').change(function() {
                loadEmployees();
            });

            $('#end_date').change(function() {
                loadEmployees();
            });

            function loadEmployees() {
                var applicable_date = $('#applicable_date').val();
                var end_date = $('#end_date').val();
                $.ajax({
                    type: "GET",
                    url: "{{ route('get.workday') }}",
                    data: {
                        applicable_date: applicable_date,
                        end_date: end_date,
                    },
                }).done(function(data) {
                    if (data) {
                        $('#number_day').val(data);
                    }
                })
            };
        });
    </script>
@endsection

@section('content')
    @include('sweetalert::alert')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Thêm ngày công
                </h1>
            </div>
            <a href="{{ url('admin/workday') }}" style="text-decoration: revert">
                <i class="fas fa-caret-left"></i> Trở về
            </a>
        </div>

    </div>
    <div class="content">
        <?php
        use Carbon\Carbon;
        ?>
        <div class="block block-rounded">
            <div class="block-content block-content-full">
                <form action="{{ route('workday.store') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="row push">
                        <div class="col-lg-4"></div>
                        <div class="col-lg-8 col-xl-5">
                            <div class="form-group">
                                <label for="example-text-input">Tuần<span class="text-danger">*</span></label>
                                <select name="week" class="form-control" required id="week">
                                    <option value="">--Chọn tuần--</option>
                                    @for ($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}"
                                            @if (Carbon::now()->weekOfMonth == $i) selected="selected" @endif>
                                            {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="example-text-input">Tháng<span class="text-danger">*</span></label>
                                <select name="month" class="form-control" required  id="month">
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
                                <select name="year" tabindex="2" class="form-control" required id="year">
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
                                <input type="text" class="form-control" id="applicable_date" tabindex="1"
                                       placeholder="dd/mm/yyyy"
                                    name="applicable_date" value="{{ old('applicable_date') }}" autocomplete="off"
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
                                <input autocomplete="off" type="text" class="form-control" id="end_date" tabindex="2" name="end_date"
                                       placeholder="dd/mm/yyyy"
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
                                <input type="text" required class="form-control " id="number_day" name="number_day"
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
