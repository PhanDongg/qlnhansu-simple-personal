@extends('layouts.backend')
@section('css_before')
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
@endsection
@section('js_after')
    <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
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

                            $.ajax({
                                type: "GET",
                                url: "{{ route('manage-review.delete') }}",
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

            // checkbox all email
            $('#checkboxAllEmail').click(function() {
                event.preventDefault();
                swal({
                    title: `Bạn có chắc chắn muốn gửi mail tới những bản ghi được chọn?`,
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                }) .then((willSendMails) => {
                    if (willSendMails) {
                        var allids = [];
                        $('input[name="options[]"]:checked').each(function () {
                            allids.push($(this).val());
                        })

                        $('.show-wait-button').removeClass('d-none');

                        $.ajax({
                            type: "GET",
                            url: "{{ route('manage-review.send-mails') }}",
                            data: {
                                options: allids,
                            },
                            success: function (response) {
                                $('.show-wait-button').addClass('d-none');
                                location.reload(alert(response));
                            }
                        })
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
                    Danh sách review lương nhân viên
                </h1>
                <button class="btn btn-primary show-wait-button d-none">
                    <span class="spinner-border spinner-border-sm"></span>
                    Vui lòng chờ hệ thống gửi mail
                </button>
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
                            <form action="{{ route('manage-review.index') }}" class="tree-most" method="get">
                                <div class="orderby-wrapper row">
                                    <div class="col-lg-4">
                                        <label for="">Nhân viên</label>
                                        <?php echo Helper::renderSelectEmployee('name', $employee, app('request')->name, '', 'orderby form-search-select', 0); ?>
                                    </div>
                                    <div class="col-lg-4">
                                        <label for="">Khoảng ngày review</label>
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
                                           href="{{ route('advance-salary.index') }}"
                                           id="reset">
                                            <i class="fas fa-sync-alt"></i>
                                            Reset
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
            <div class="block-content block-content-full">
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
                        <th>Bắt đầu đánh giá</th>
                        <th>Kết thúc đánh giá</th>
                        <th>Điểm trung bình(H)</th>
                        <th>Mức lương(VNĐ)</th>
                        <th>Thưởng hiêu quả công việc(VNĐ)</th>
                        <th>Mục tiêu(H)</th>
                        <th style="text-align: center">
                            <div class="display-center">
                                <a class="dt-button buttons-copy btn-options btn list-add-btn btn-html5 btn-sm btn-primary"
                                   href="{{ route('manage-review.create') }}" title="Thêm mới">
                                    <i class="fas fa-plus"></i>
                                </a>
                                <a class="dt-button-left btn-options buttons-copy btn btn-html5 btn-sm btn-primary disabled btn-check-submit"
                                   id="checkboxDelete" title="Xóa bản ghi được chọn ">
                                    <i class="fas fa-trash-alt text-danger"></i>
                                </a>
                                <a class="dt-button-left buttons-copy btn-options btn btn-html5 btn-sm btn-primary disabled btn-check-submit"
                                   id="checkboxAllEmail" title="Gửi mail bản ghi được chọn">
                                    <i class="fas fa-envelope"></i>
                                </a>
                            </div>
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($manageReviews as $manageReview)
                        <tr>
                            <td style="text-align: center">
                                    <span class="custom-checkbox">
                                        <input type="checkbox" name="options[]" value="{{ $manageReview->id }}">
                                        <label for="checkbox1"></label>
                                    </span>
                            </td>
                            <td class="font-w600">
                                <em class="text-muted">{{ $manageReview->employee->name }}</em>
                            </td>
                            <td class="font-w600">
                                <em class="text-muted">{{ date('d/m/Y', strtotime($manageReview->start_date)) }}</em>
                            </td>
                            <td class="font-w600">
                                <em class="text-muted">{{ date('d/m/Y', strtotime($manageReview->end_date)) }}</em>
                            </td>
                            <td class="font-w600">
                                <em class="text-muted">
                                        <?php
                                        $scoreInformation = json_decode($manageReview->score_information, true);
                                        $totalScoreArray = (is_array($scoreInformation) && (end($scoreInformation) !== null)) ? end($scoreInformation) : '';
                                        $result = (is_array($totalScoreArray) && isset($totalScoreArray['total_score_information'])) ? $totalScoreArray['total_score_information'] : '';
                                        echo $result;
                                        ?>
                                </em>
                            </td>
                            <td class="font-w600">
                                <em class="text-muted">{{ $manageReview->salary }}</em>
                            </td>
                            <td class="font-w600">
                                <em class="text-muted">{{ $manageReview->reward }}</em>
                            </td>
                            <td class="font-w600">
                                <em class="text-muted">{{ $manageReview->targets }}</em>
                            </td>
                            <td style="text-align: center">
                                <div class="display-center">
                                    <a class="dt-button buttons-copy btn btn-html5 btn-options btn-sm btn-primary"
                                       title="Sửa" href="{{ route('manage-review.edit', $manageReview->id) }}">
                                        <i class="fas fa-edit " style="font-size: 14px"></i>
                                    </a>
                                    <form action="{{ route('manage-review.destroy', $manageReview->id) }}"
                                          method="post">
                                        @csrf
                                        @method("DELETE")
                                        <button
                                            class="dt-button buttons-copy btn btn-options btn-html5 btn-sm btn-primary submit_delete"
                                            title="Xóa" type="submit">
                                            <i class="fas fa-trash-alt text-danger"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('manage-review.send.mail', $manageReview->id) }}" style="" title="Gửi mail"
                                       class="dt-button btn-link-mail buttons-copy btn btn-html5 btn-options  btn-sendmail-link btn-sm btn-primary">
                                        <i class="fas fa-envelope" style="font-size: 16px"></i>
                                    </a>
                                    <a href="{{ URL::to('admin/manage-review/export', $manageReview->id) }}" title="Xem nhanh"
                                       class="dt-button buttons-copy btn-link-pdf btn btn-html5 btn-options btn-sm btn-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
{{--                {{ $manageReview->links() }}--}}
            </div>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
