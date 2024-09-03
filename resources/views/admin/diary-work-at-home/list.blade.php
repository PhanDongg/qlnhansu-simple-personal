@extends('layouts.backend')
@section('css_before')
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
@endsection
@section('js_after')
    <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
    <script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function () {
            var checkboxAll = $('#selectAll');
            var checkboxItem = $('input[name="options[]"]')
            var checkboxSubmit = $('.btn-check-submit');

            $('form').submit(function (e) {
                var start = $('#from').val();
                var end = $('#to').val();
                if (start == "" && end != "" || start != "" && end == "") {
                    e.preventDefault();
                    alert("Phải nhập đầy đủ ngày bắt đầu và kết thúc trong khoảng!")
                }
            })

            $('#export').click(function (e) {
                e.preventDefault();
                var name = $('select[name="name"]').val();
                var start = $('#from').val();
                var end = $('#to').val();
                let _url = `{{ url('/admin/export-work-at-home') }}?name=${name}&start_date=${start}&end_date=${end}`;
                window.open(_url, '_blank');
            });

            // checkbox all checked
            checkboxAll.change(function () {
                var isCheckedAll = $(this).prop('checked');
                checkboxItem.prop('checked', isCheckedAll);
                renderCheckAllSubmitBtn();
            });

            // checkbox item checked
            checkboxItem.change(function () {
                var isCheckedAll = checkboxItem.length === $('input[name="options[]"]:checked').length
                checkboxAll.prop('checked', isCheckedAll);
                renderCheckAllSubmitBtn();
            })

            function renderAllCompanySelection() {
                var option_html = $('.orderby.form-search-select').html();
                option_html += '<option value="allCompany">Toàn công ty</option>';
                $('.orderby.form-search-select').html(option_html);
            }

            renderAllCompanySelection();

            // render check all submit changed
            function renderCheckAllSubmitBtn() {
                var checkedCount = $('input[name="options[]"]:checked').length;

                if (checkedCount > 0) {
                    checkboxSubmit.removeClass('disabled');
                } else {
                    checkboxSubmit.addClass('disabled');
                }
            }

            // checkbox all delete
            $('#checkboxDelete').click(function (event) {
                event.preventDefault();
                swal({
                    title: `Bạn có chắc chắn muốn xóa bản ghi?`,
                    text: "Nếu bạn xóa, nó sẽ biến mất.",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                    .then((willDelete) => {
                        if (willDelete) {
                            var allids = [];
                            $('input[name="options[]"]:checked').each(function () {
                                allids.push($(this).val());
                            })

                            console.log(allids);
                            $.ajax({
                                type: "GET",
                                url: "{{ route('delete.diary-work-at-home') }}",
                                data: {
                                    options: allids,
                                },
                                success: function (response) {
                                    location.reload(alert(response));
                                }
                            })
                        }
                    });

            })

            // confirm delete
            $('.submit_delete').click(function (event) {
                var form = $(this).closest("form");
                event.preventDefault();
                swal({
                    title: `Bạn có chắc chắn muốn xóa bản ghi?`,
                    text: "Nếu bạn xóa, nó sẽ biến mất.",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                    .then((willDelete) => {
                        if (willDelete) {
                            form.submit();
                        }
                    });
            })
        });
    </script>
    <script>
        // khoảng ngày áp dụng
        $(function () {
            var dateFormat = "dd-mm-yy",
                from = $("#from")
                    .datepicker({
                        currentText: "Now",
                        dateFormat: "dd-mm-yy",
                        defaultDate: "+1w",
                        changeMonth: true,
                        numberOfMonths: 1
                    })
                    .on("change", function () {
                        to.datepicker("option", "minDate", getDate(this));
                    }),
                to = $("#to").datepicker({
                    dateFormat: "dd-mm-yy",
                    defaultDate: "+1w",
                    changeMonth: true,
                    numberOfMonths: 1
                })
                    .on("change", function () {
                        from.datepicker("option", "maxDate", getDate(this));
                    });

            function getDate(element) {
                var date;
                try {
                    date = $.datepicker.parseDate(dateFormat, element.value);
                } catch (error) {
                    date = null;
                }

                return date;
            }
        });
        // khoảng ngày kết thúc
    </script>
@endsection

@section('content')
    <?php

    use App\Helpers\Helper;

    ?>
    @include('sweetalert::alert')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Nhật ký làm việc ở nhà
                </h1>
            </div>
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Dynamic Table Full -->
        <div class="block block-rounded" style="overflow-x: auto">
            <div class="block-header">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="form-search">
                            <form action="{{ route('diary-work-at-home.index') }}" class="tree-most" method="get">
                                <div class="orderby-wrapper row">
                                    <div class="col-lg-4">
                                        <label for="">Nhân viên</label>
                                        <?php echo Helper::renderSelectEmployee('name', $employee, app('request')->name, '', 'orderby form-search-select', 0); ?>
                                    </div>
                                    <div class="col-lg-4">
                                        <label for="">Khoảng ngày làm việc ở nhà</label>
                                        <div class="form-datepicker">
                                            <input type="text" id="from" title="Khoảng ngày đầu"
                                                   value="<?php echo request()->start_date?>" placeholder="dd/mm/yy"
                                                   name="start_date">
                                            ~
                                            <input type="text" id="to" title="Khoảng ngày cuối"
                                                   value="<?php echo request()->end_date  ?>" placeholder="dd/mm/yy"
                                                   name="end_date">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 form-search-btn">
                                        <button class="btn-primary btn-search ml-2" id="submit"><i
                                                class="fas fa-search"></i>
                                            Tìm kiếm
                                        </button>
                                        <a class="btn-secondary btn-reset ml-2"
                                           href="{{ route('diary-work-at-home.index') }}"
                                           id="reset">
                                            <i class="fas fa-sync-alt"></i>
                                            Reset
                                        </a>
                                    </div>
                                    <div class="col-lg-4 form-search-btn">
                                        <a class="btn-primary btn-export ml-2 bg-success" id="export"><i
                                                class="fas fa-search"></i>
                                            Xuất excel
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 list-add">

                    </div>
                </div>
            </div>
            <div class="block-content block-content-full position-relative" >
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table class="table table-bordered table-striped table-vcenter ">
                    <thead>
                    <tr>
                        <th style="text-align: center">
                                <span class="custom-checkbox">
                                    <input type="checkbox" id="selectAll">
                                    <label for="selectAll"></label>
                                </span>
                        </th>
                        <th class="d-none d-sm-table-cell">Nhân viên</th>
                        <th>Ngày bắt đầu</th>
                        <th>Ngày kết thúc</th>
                        <th>Số Ngày</th>
                        <th>Thời gian</th>
                        <th>Lý do</th>
                        <th>Hiệu quả đạt được (h)</th>
                        <th>Hiệu Suất</th>
                        <th style="text-align: center">
                            <div class="display-center">
                                <a class="dt-button buttons-copy btn-options btn list-add-btn btn-html5 btn-sm btn-primary"
                                   href="{{ route('diary-work-at-home.create') }}" title="Thêm mới">
                                    <i class="fas fa-plus"></i>
                                </a>
                                <a class="dt-button-left btn-options buttons-copy btn btn-html5 btn-sm btn-primary disabled btn-check-submit"
                                   id="checkboxDelete" title="Xóa bản ghi được chọn ">
                                    <i class="fas fa-trash-alt text-danger"></i>
                                </a>
                            </div>
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($diary as $dry)
                            <?php
                            $timeEndDate = strtotime($dry->end_date);
                            $timeStartDate = strtotime($dry->start_date);
                            $seconds_diff = -1;
                            if($timeEndDate>=$timeStartDate){
                                $seconds_diff  = $timeEndDate - $timeStartDate;
                            }
                            $days_diff = $seconds_diff > -1 ? round($seconds_diff / (60 * 60 * 24)) + 1 : 0;

                            $titleTime = '';
                            $timeWorkAtHome = 7.5;
                            switch ($dry->time) {
                                case 0:
                                    $titleTime = 'Cả ngày';
                                    $days_diff_label = $days_diff;
                                    break;
                                case 1:
                                    $timeWorkAtHome = 4;
                                    $days_diff = $days_diff!=1?($days_diff/2):$days_diff;
                                    $days_diff_label = $days_diff/2;
                                    $titleTime = 'Buổi sáng';
                                    break;
                                case 2:
                                    $timeWorkAtHome = 3.5;
                                    $days_diff = $days_diff!=1?($days_diff/2):$days_diff;
                                    $days_diff_label = $days_diff/2;
                                    $titleTime = 'Buổi chiều';
                                    break;
                            }

                            $numberEmployee = !empty($dry->number_employee)?$dry->number_employee:1;
                            $totalTimeWorkAtHome = floatval($dry->performance) + floatval($dry->hrm_performance);

                            echo $days_diff;
                            $performancePercent = $days_diff > 0 ? round(($totalTimeWorkAtHome / ($timeWorkAtHome * $numberEmployee *  $days_diff)) * 100,2) : 0;

                            if ($performancePercent < 50) {
                                $color = 'yellow';
                            } elseif ($performancePercent < 55) {
                                $color = 'burlywood';
                            } elseif ($performancePercent < 65) {
                                $color = 'orange';
                            } elseif ($performancePercent < 80) {
                                $color = 'greenyellow';
                            } else {
                                $color = 'lawngreen';
                            }

                            ?>
                        <tr class="color-black" style="background-color: {{ $color }}" >
                            <td style="text-align: center">
                                    <span class="custom-checkbox">
                                        <input type="checkbox" name="options[]" value="{{ $dry->id }}">
                                        <label for="checkbox1"></label>
                                    </span>
                            </td>
                            <td class="">
                                <em class="">{{ empty($dry->employee->name)?'Toàn công ty':$dry->employee->name }}</em>
                            </td>
                            <td class="font-w600">
                                <em class="">{{ date('d/m/Y', strtotime($dry->start_date)) }}</em>
                            </td>
                            <td class="font-w600">
                                <em class="">{{ date('d/m/Y', strtotime($dry->end_date)) }}</em>
                            </td>
                            <td>
                                <em class="">{{ $days_diff_label }} </em>
                            </td>
                            <td>
                                <em class="">{{ $titleTime }} </em>
                            </td>
                            <td>
                                <em class="">{{ $dry->reason }} </em>
                            </td>
                            <td>
                                <em class="">{{ floatval($dry->performance) + floatval($dry->hrm_performance) }}</em>
                            </td>
                            <td>
                                <em class="">{{ $performancePercent . '%' }} </em>
                            </td>
                            <td style="text-align: center">
                                <div class="display-center">
                                    <a class="dt-button buttons-copy btn btn-html5 btn-options btn-sm btn-primary"
                                       title="Sửa" href="{{ route('diary-work-at-home.edit', $dry->id) }}">
                                        <i class="fas fa-edit " style="font-size: 14px"></i>
                                    </a>
                                    <form action="{{ route('diary-work-at-home.destroy', $dry->id) }}" method="post">
                                        @csrf
                                        @method("DELETE")
                                        <button
                                            class="dt-button buttons-copy btn btn-options btn-html5 btn-sm btn-primary submit_delete"
                                            title="Xóa" type="submit">
                                            <i class="fas fa-trash-alt text-danger"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <?php if (request()->name || request()->start_date || request()->start_date):?>
                    <h3 style="position: absolute;top: 0;left: 20px;color: blue; font-size: 15px !important;"> Tổng số ngày làm ở nhà: (<?php echo $totalHoliday?>)</h3>
                <?php endif; ?>
                {{ $diary->appends(request()->query())->links() }}
            </div>

        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->

@endsection
