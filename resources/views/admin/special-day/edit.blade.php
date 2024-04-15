@extends('layouts.backend')

@section('css_before')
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

            function configureDatePicker(selector) {
                $(selector).datepicker({
                    dateFormat: "dd/mm",
                    autoclose: true,
                    keyboardNavigation: false,
                    todayHighlight: true,
                    changeMonth: true,
                    changeYear: true
                });
                $(selector).keydown(false);
            }
            configureDatePicker('#date');
        }
    </script>
    <script type="text/javascript">
    </script>
@endsection

@section('content')
    <!-- Hero -->
    @include('sweetalert::alert')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Cập nhật lời chúc
                </h1>
            </div>
            <a href="{{ route('special-days.index') }}" style="text-decoration: revert">
                <i class="fas fa-caret-left"></i> Trở về
            </a>
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Dynamic Table Full -->
        <div class="container">
            <form style="width: 100%" action="{{ route('special-days.update', $specialDay->id) }}" method="post">
                @csrf
                <div class="row">

                    <div class="mb-3 col-lg-12">
                        <label for="exampleInputEmail1" class="form-label">Ngày</label>
                        <input type="text" class="form-control" tabindex="9" id="date" name="date"
                               placeholder="dd/mm" required aria-describedby="emailHelp"
                               value="{{ $specialDay->day.'/'.$specialDay->month }}">
                    </div>

                    <div class="mb-3 col-lg-12">
                        <label for="exampleInputEmail1" class="form-label">Value</label>
                        <textarea rows="4" class="form-control" tabindex="9" id=""
                            name="congratulations" required aria-describedby="emailHelp">{{$specialDay->congratulations}}</textarea>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Lời chúc dành cho</label>
                        <select name="type" id="" class="form-control">
                            <option @if($specialDay->type == 1) selected @endif value="1">Sinh Nhật Nhân Viên (Nam)</option>
                            <option @if($specialDay->type == 2) selected @endif value="2">Sinh Nhật Nhân Viên (Nữ)</option>
                            <option @if($specialDay->type == 3) selected @endif value="3">Ngày Đặc Biệt</option>
                        </select>
                    </div>

                    <div class="col-lg-12">
                        <button id="submit" type="submit" tabindex="10" class="btn btn-primary ">Submit</button>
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
