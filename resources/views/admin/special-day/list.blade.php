@extends('layouts.backend')
@section('css_before')
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
@endsection
@section('js_after')
    <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {

        });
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
                    Danh sách ngày lễ
                </h1>
            </div>
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Dynamic Table Full -->
        <div class="block block-rounded" style="overflow-x: auto">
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
                            <th class="d-sm-table-cell text-center">Ngày</th>
                            <th class="text-center">Lời chúc</th>
                            <th class="text-center">Phân loại lời lời chúc</th>
                            <th style="text-align: center">
                                <div class="display-center">
                                    <a class="dt-button buttons-copy btn-options btn list-add-btn btn-html5 btn-sm btn-primary"
                                        href="{{ route('special-days.create') }}" title="Thêm mới">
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
                        @foreach ($specialDays as $specialDay)
                                <?php
                                    $isSpecialDay = false;
                                    switch ($specialDay->type)   {
                                        case \App\Models\SpecialDay::HAPPY_BIRTHDAY_MALE:
                                            $specialDayText = 'Sinh Nhật Nhân Viên (Nam)';
                                            break;
                                        case \App\Models\SpecialDay::HAPPY_BIRTHDAY_FEMALE:
                                            $specialDayText = 'Sinh Nhật Nhân Viên (Nữ)';
                                            break;
                                        case \App\Models\SpecialDay::SPECIAL_DAY:
                                            $specialDayText = 'Ngày Đặc Biệt';
                                            $isSpecialDay = true;
                                            break;
                                    }

                                ?>
                            <tr>
                                <td style="text-align: center">
                                    <span class="custom-checkbox">
                                        <input type="checkbox" name="options[]" value="{{ $specialDay->id }}">
                                        <label for="checkbox1"></label>
                                    </span>
                                </td>
                                <td class="font-w600 text-center">
                                    <em class="text-muted ">{{ $isSpecialDay?$specialDay->day.'/'.$specialDay->month:'Sinh Nhật' }}</em>
                                </td>
                                <td class="font-w600 text-center">
                                    <em class="text-muted ">{!! $specialDay->congratulations !!}</em>
                                </td>
                                <td class="font-w600 text-center">
                                    <em class="text-muted ">{{ $specialDayText }}</em>
                                </td>
                                <td style="text-align: center">
                                    <div class="display-center">
                                        <a class="dt-button buttons-copy btn btn-html5 btn-options btn-sm btn-primary"
                                            title="Sửa" href="{{ route('special-days.edit', $specialDay->id) }}">
                                            <i class="fas fa-edit " style="font-size: 14px"></i>
                                        </a>
                                        <form action="{{ route('special-days.destroy', $specialDay->id) }}" method="post">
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
            </div>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
