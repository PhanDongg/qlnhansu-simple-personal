@extends('layouts.backend')

@section('css_before')
    <style>
        .buttonload {
            background-color: #04AA6D;
            border: none;
            color: white;
            padding: 1px 24px;
            font-size: 16px;
        }

        /* Add a right margin to each icon */
        .fa {
            margin-left: -12px;
            margin-right: 8px;
        }
    </style>
@endsection

@section('js_after')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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
        });
    </script>
@endsection

@section('content')
    <?php
    use Carbon\Carbon;
    ?>
    <!-- Hero -->
    @include('sweetalert::alert')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Cập nhật nhật ký làm ở nhà
                </h1>
            </div>
            <a href="{{ url('admin/employee-performance-weekly/index') }}" style="text-decoration: revert">
                <i class="fas fa-caret-left"></i> Trở về
            </a>
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Dynamic Table Full -->
        <div class="container">
            <form style="width: 100%" action="{{ route('employee-performance-weekly.update', $employeePerformanceWeekly->id) }}" method="post">
                @csrf
                @method('put')
                <div class="row">

                    <div class="mb-3 col-lg-12">
                        <label for="" class="form-label">Họ Tên Nhân Viên</label>
                        <input type="text" tabindex="6" class="form-control" name="name" required
                            value="{{ $employeePerformanceWeekly->name }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-4">
                        <label for="">Năm</label>
                        <select name="year" class="form-search-select" id="year">
                            <option value="">--Chọn năm--</option>
                            @for ($i = -2; $i <= 2; $i++)
                                <option value="{{ Carbon::now()->year + $i }}"
                                        @if (Carbon::now()->year + $i == $employeePerformanceWeekly->year) selected="selected" @endif>
                                    {{ Carbon::now()->year + $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="mb-3 col-lg-4">
                        <label for="month">Tháng</label>
                        <select name="month" class="form-search-select" id="month">
                            <option value="">--Chọn tháng--</option>
                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}"
                                        @if ($i == $employeePerformanceWeekly->month) selected="selected" @endif>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="mb-3 col-lg-4">
                        <label for="week">Tuần</label>
                        <select name="week" class="form-search-select" id="week">
                            <option value="">--Chọn tháng--</option>
                            @for ($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}"
                                        @if (app('request')->month == $employeePerformanceWeekly->week) selected="selected" @endif>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    {{--Tuần 1--}}
                    <div class="mb-1 col-lg-12">
                        <label for="week">Tuần 1</label>
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Outsource Report</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w1_out_reporttime"
                               value="{{ $employeePerformanceWeekly->w1_out_reporttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Outsource Spent</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w1_out_spenttime"
                               value="{{ $employeePerformanceWeekly->w1_out_spenttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Product Report</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w1_pro_reporttime"
                               value="{{ $employeePerformanceWeekly->w1_pro_reporttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Product Spent</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w1_pro_spenttime"
                               value="{{ $employeePerformanceWeekly->w1_pro_spenttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    {{--Tuần 2--}}
                    <div class="mb-1 col-lg-12">
                        <label for="week">Tuần 2</label>
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Outsource Report</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w2_out_reporttime"
                               value="{{ $employeePerformanceWeekly->w2_out_reporttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Outsource Spent</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w2_out_spenttime"
                               value="{{ $employeePerformanceWeekly->w2_out_spenttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Product Report</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w2_pro_reporttime"
                               value="{{ $employeePerformanceWeekly->w2_pro_reporttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Product Spent</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w2_pro_spenttime"
                               value="{{ $employeePerformanceWeekly->w2_pro_spenttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    {{--Tuần 3--}}
                    <div class="mb-1 col-lg-12">
                        <label for="week">Tuần 3</label>
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Outsource Report</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w3_out_reporttime"
                               value="{{ $employeePerformanceWeekly->w3_out_reporttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Outsource Spent</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w3_out_spenttime"
                               value="{{ $employeePerformanceWeekly->w3_out_spenttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Product Report</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w3_pro_reporttime"
                               value="{{ $employeePerformanceWeekly->w3_pro_reporttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Product Spent</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w3_pro_spenttime"
                               value="{{ $employeePerformanceWeekly->w3_pro_spenttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    {{--Tuần 4--}}
                    <div class="mb-1 col-lg-12">
                        <label for="week">Tuần 4</label>
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Outsource Report</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w4_out_reporttime"
                               value="{{ $employeePerformanceWeekly->w4_out_reporttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Outsource Spent</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w4_out_spenttime"
                               value="{{ $employeePerformanceWeekly->w4_out_spenttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Product Report</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w4_pro_reporttime"
                               value="{{ $employeePerformanceWeekly->w4_pro_reporttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Product Spent</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w4_pro_spenttime"
                               value="{{ $employeePerformanceWeekly->w4_pro_spenttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    {{--Tuần 5--}}
                    <div class="mb-1 col-lg-12">
                        <label for="week">Tuần 5</label>
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Outsource Report</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w5_out_reporttime"
                               value="{{ $employeePerformanceWeekly->w5_out_reporttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Outsource Spent</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w5_out_spenttime"
                               value="{{ $employeePerformanceWeekly->w5_out_spenttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Product Report</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w5_pro_reporttime"
                               value="{{ $employeePerformanceWeekly->w5_pro_reporttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-3">
                        <label for="" class="form-label">Product Spent</label>
                        <input type="number" step="any" tabindex="6" class="form-control" name="w5_pro_spenttime"
                               value="{{ $employeePerformanceWeekly->w5_pro_spenttime }}" id="reason" aria-describedby="emailHelp">
                    </div>

                    <div class="col-lg-12">
                        <button type="submit" tabindex="10" class="btn btn-primary ">Submit</button>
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
