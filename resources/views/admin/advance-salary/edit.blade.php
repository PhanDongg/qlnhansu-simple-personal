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


            $('#submit').click(function (){
                let date =  $('#date').val();
                $('#date').val(date.split("/").reverse().join("-"));
            });

            new Cleave('#amount', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
            loadEmployees();
            function loadEmployees() {

                var id = $('#employee').val();
                $.ajax({
                    type: "GET",
                    url: "{{ route('diary-work-at-home.employee') }}",
                    data: {
                        id: id,
                    },
                }).done(function(data) {
                    var html_option = '';
                    if (!data) {
                        html_option = '<option value="">--Chọn nhân viên--</option>';
                    } else {
                        data.forEach(function(item, index) {
                            html_option += '<option value="' + item.id + '" '+(item.id == id ? 'selected' : '')+' >' + item.name +'</option>';
                        });
                        $('#employee').html(html_option);
                    }
                })
            };

        });
    </script>
@endsection

@section('content')
    <!-- Hero -->
    @include('sweetalert::alert')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Cập nhật nhật ký ứng lương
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
        <!-- Dynamic Table Full -->
        <div class="container">
            <form style="width: 100%" action="{{ route('advance-salary.update', $advance->id) }}" method="post">
                @csrf
                @method('put')
                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Nhân viên</label>
                        <select name="employee_id" tabindex="3" class="form-control" required  id="employee">
                            <option value="{{old('employee_id',$advance->employee_id) }}" selected >{{ empty($dry->employee->name) }} </option>
                        </select>
                        <div id="emailHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Ngày ứng</label>
                        <input autocomplete="off" type="text" tabindex="1" class="form-control" name="date" required
                               placeholder="dd/mm/yyyy"
                               value="{{ date('d/m/Y', strtotime($advance->date)) }}" id="date" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Số tiền</label>
                        <input type="text" tabindex="6" class="form-control" name="amount" required
                               value="{{ $advance->amount }}" id="amount" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="" class="form-label">Lý do</label>
                        <input type="text" tabindex="7" class="form-control" name="note" required
                               value="{{ $advance->note }}" id="note" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <div id="emailHelp" class="form-text">
                                @if ($errors->has('note'))
                                    <span style="color: red">
                                    <strong>{{ $errors->first('note') }}</strong>
                                </span>
                                @endif

                            </div>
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
