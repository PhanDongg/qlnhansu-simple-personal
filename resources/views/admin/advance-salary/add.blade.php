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
        }
    </script>
    <script type="text/javascript">
        $(document).ready(function() {

            $('#date').datepicker({
                dateFormat: "dd/mm/yy",
                autoclose: true,
                keyboardNavigation: false,
                todayHighlight: true,
                changeMonth: true,
                changeYear: true
            });
            $('#date').keydown(false);


            new Cleave('#amount', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });

            loadEmployees();

            function loadEmployees() {

                $.ajax({
                    type: "GET",
                    url: "{{ route('advance-salary.employee') }}",
                }).done(function(data) {
                    var html_option = '';
                    if (!data) {
                        html_option = '<option value="">--Chọn nhân viên--</option>';
                    } else {
                        data.forEach(function(item, index) {
                            html_option += '<option value="' + item.id + '">' + item.name +
                                '</option>';
                        });
                        $('#employee').html(html_option);
                    }
                })
            };

            $('#submit').click(function (){
                let date =  $('#date').val();
                $('#date').val(date.split("/").reverse().join("-"));
            });
        });
    </script>
@endsection

@section('content')
    @include('sweetalert::alert')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Thêm nhật ký ứng lương
                </h1>
            </div>
            <a href="{{ url('admin/advance-salary') }}" style="text-decoration: revert">
                <i class="fas fa-caret-left"></i> Trở về
            </a>
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Info -->

        <!-- END Info -->

        <!-- Dynamic Table Full -->
        <div class="container">
            <form style="width: 100%" action="{{ route('advance-salary.store') }}" method="post">
                @csrf
                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Đối tượng</label>
                        <select name="employee_id" class="form-control" tabindex="3" required
                                value="{{ old('employee_id') }}" id="employee">
                            <option value="">--Đối tượng--</option>
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Ngày ứng</label>
                        <input type="text" class="form-control" id="date" tabindex="1" name="date" required
                               placeholder="dd/mm/yyyy"
                            value="{{ old('date') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <div id="emailHelp" class="form-text">
                                @if (is_object($errors) && $errors->has('date'))
                                    <span style="color: red">
                                        <strong>{{ $errors->first('date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Số tiền</label>
                        <input type="text" tabindex="1" class="form-control" name="amount" required
                               value="{{ old('amount') }}" aria-describedby="emailHelp" id="amount">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('amount')
                                {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Lý do</label>
                        <input type="text" tabindex="1" class="form-control" name="note" required
                               value="{{ old('note') }}" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('note')
                                {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Trạng thái</label>
                        <select name="status" tabindex="3" class="form-control" required  id="status">
                            <option value="0" selected >Chưa phê duyệt </option>
                            <option value="1" selected >Phê duyệt </option>
                        </select>
                        <div id="emailHelp" class="form-text"></div>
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
