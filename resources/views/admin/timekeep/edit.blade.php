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
            $('#break_time').datepicker({
                dateFormat: "dd/mm/yy",
                autoclose: true,
                keyboardNavigation: false,
                todayHighlight: true,
                changeMonth: true,
                changeYear: true
            });
            $('#break_time').keydown(false);

            $('#submit').click(function (){
               let val =  $('#break_time').val();
                $('#break_time').val(val.split("/").reverse().join("-"));
            })
        });
    </script>
@endsection

@section('content')
    @include('sweetalert::alert')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-itemTks-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Cập nhật ngày nghỉ
                </h1>
            </div>
            <a href="{{ url('admin/timekeep') }}" style="text-decoration: revert">
                <i class="fas fa-caret-left"></i> Trở về
            </a>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content block-content-full">
                <form action="{{ route('timekeep.update', $itemTk->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="row push">
                        <div class="col-lg-4"></div>
                        <div class="col-lg-8 col-xl-5">
                            <div class="form-group">
                                <label for="example-text-input">Nhân viên <span class="text-danger">*</span></label>
                                <select name="employee_id" id="employee" required class="form-control" required>
                                    <option value="">--Chọn nhân viên--</option>
                                    @foreach ($employee as $emp)
                                        <option value="{{ $emp->id }}"
                                            {{ old('nhanvien_id', $itemTk->employee_id) == $emp->id ? 'selected' : '' }}>
                                            {{ $emp->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="example-text-input">Thời gian nghỉ <span class="text-danger">*</span></label>
                                <input type="text" required class="form-control @error('break_time') is-invalid @enderror"
                                    id="break_time" name="break_time" placeholder="Thời gian nghỉ"
                                    value="{{ date('d/m/Y', strtotime($itemTk->break_time)) }}">
                                @error('break_time')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="example-email-input">Số ngày nghỉ <span class="text-danger">*</span></label>
                                <input type="text" required
                                    class="form-control @error('number_days_off') is-invalid @enderror"
                                    id="example-email-input" name="number_days_off" placeholder="Số ngày nghỉ"
                                    value="{{ old('number_days_off', $itemTk->number_days_off) }}">
                                @error('number_days_off')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Chỉ chế độ thai sản <span class="text-danger">*</span></label>
                                <?php $arrayMaternity = ['yes' => 'có', 'no' => 'không']; ?>
                                <select class="custom-select @error('maternity') is-invalid @enderror" required
                                    id="example-select-custom" name="maternity">
                                    <option value="">--Chọn chế độ--</option>
                                    @foreach ($arrayMaternity as $key => $item)
                                        <option value="{{ $key }}"
                                            @if ($key == $itemTk->maternity) selected="selected" @endif;>
                                            {{ $item }}
                                        </option>
                                    @endforeach;
                                </select>
                                @error('maternity')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="example-email-input">Lí do nghỉ <span class="text-danger">*</span></label>
                                <input type="text" required
                                    class="form-control @error('reason_for_leave') is-invalid @enderror"
                                    id="example-email-input" name="reason_for_leave" placeholder="Lí do nghỉ"
                                    value="{{ old('reason_for_leave', $itemTk->reason_for_leave) }}">
                                @error('reason_for_leave')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row itemTks-push">
                        <div class="col-lg-7 offset-lg-4">
                            <button id="submit" type="submit" class="btn btn-alt-primary">Cập nhật</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
