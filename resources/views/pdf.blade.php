<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Thông báo lương</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
        <style>
            img {
                width: 200px;
            }

            html {
                font-family: DejaVu Sans !important;
            }

            h2 strong {
                font-size: 13px;
                text-transform: uppercase;
            }

            h1,
            h2,
            h3,
            h4 {
                font-size: 15px;
            }

            p {
                font-size: 13px;
            }

            td,
            th {
                font-size: 14px;
                line-height: 11px;
            }

            tr {
                height: 10px;
            }

            td i {
                font-size: 13px;
            }

        </style>
    </head>

    <body>
        <?php

        use Carbon\Carbon;

        $date = Carbon::create($salary->approval_date);
        $titleSex = 'anh';
        if ($salary->employee->sex == 'Nam') {
            $titleSex = 'anh';
        } elseif ($salary->employee->sex == 'Nu') {
           $titleSex = 'chị';
        }
        ?>
        <div class="app">
            <div class="container">
                <table style="width: 100%;" class="m-t-80 " cellpadding="-0">
                    <tr>
                        <td rowspan="2" colspan="2">
                            <div class="  header-logo">
                                <img
                                    src="data:image/png;base64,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" />
                            </div>
                        </td>

                        <td rowspan="3" colspan="2" style="text-align: center">
                            <div class="header-text">
                                <div class="header-text-heading">
                                    <h2>
                                        <strong>
                                            Cộng hòa xã hội chủ nghĩa việt nam
                                        </strong>
                                    </h2>
                                    <h3>
                                        <strong>
                                            Độc lập - Tự do - Hạnh phúc
                                        </strong>
                                    </h3>
                                    <p>
                                        <strong>
                                            -----oOo-----
                                        </strong>
                                    </p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr></tr>
                    <tr></tr>
                    <tr></tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td colspan="2" style="text-align: center">
                            <div class="header-text">
                                <div class="header-text-date">
                                    <i>
                                        Vinh, ngày
                                        <span>
                                            {{ $date->day }}
                                        </span>
                                        tháng
                                        <span>
                                            {{ $date->month }}
                                        </span>
                                        năm
                                        {{ $date->year }}
                                    </i>
                                </div>
                            </div>
                        </td>
                        <td></td>
                    </tr>
                    <tr></tr>
                    <tr class="header-title">
                        <td colspan="4" style="text-align: center">
                            <h2>
                                <strong>
                                    Thông báo lương tháng {{ $salary->month }} - {{ $salary->year }}
                                </strong>
                            </h2>
                        </td>
                        <td></td>
                    </tr>


                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>
                            <i>
                                <strong>
                                    Kính gửi {{$titleSex}}:
                                </strong>
                            </i>
                        </td>
                        <td>
                            <p>
                                <strong>
                                    {{ $salary->employee->name }}
                                </strong>
                            </p>
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>
                            <i>
                                <strong>
                                    Vị trí công việc:
                                </strong>
                            </i>
                        </td>
                        <td>
                            <p>
                                {{ $salary->employee->position }}
                            </p>
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr></tr>
                    <tr>
                        <td colspan="4">
                            <p>
                                <strong>FGC Techlution</strong> xin trân trọng thông báo chi tiết lương tháng
                                {{ $salary->month }} năm {{ $salary->year }}
                                của
                                {{$titleSex}}
                                như sau:
                            </p>
                        </td>
                    </tr>
                    <tr></tr>
                    <tr>
                        <td colspan="2">
                            <p>Tổng số ngày công trong tháng: (T)</p>
                        </td>
                        <td></td>
                        <td>
                            <p>
                                {{ $dataSalary->work_day }}</p>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <p>Ngày nghỉ phép có lương (Tp)</p>
                        </td>
                        <td></td>
                        <td>
                            <p>
                                {{ $dataSalary->paid_leave }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <p>Ngày nghỉ không nhận lương (Tn)</p>
                        </td>
                        <td></td>
                        <td>
                            <p>
                                {{ $dataSalary->unpaid_leave }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <p>Lương trung bình của năm làm việc trước (Lt)</p>
                        </td>
                        <td></td>
                        <td>
                            <p>{{ number_format($dataSalary->salary_last_year, 0, '.', ',') }}</p>
                        </td>
                    </tr>
                    <tr style="height: 10px">
                        <td>
                            <p>
                                <strong>
                                    Chi tiết các mục:
                                </strong>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4">
                            <table border="0" width="100%" cellpadding="10" cellspadding="0" class="table"
                                   style="border-collapse:collapse">
                                <tr>
                                    <th style="text-align: center; width: 2%; border: 1px solid #666666; ">TT</th>
                                    <th style="border: 1px solid #666666; width: 50%;">
                                        Nội dung
                                    </th>
                                    <th style="border: 1px solid #666666; width: 18%;">
                                        Số tiền
                                    </th>
                                    <th style="border: 1px solid #666666; width: 30%;">
                                        Ghi chú
                                    </th>
                                </tr>
                                <tbody>

                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">1</td>
                                        <td style="border: 1px solid #666666;">Lương chuyên môn (L1)</td>
                                        <td style="border: 1px solid #666666; text-align: right">
                                            <?php
                                            echo number_format($dataSalary->month_salary, 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="border: 1px solid #666666;">
                                            <?php
                                            echo $dataSalary->note_l1;
                                            ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">2</td>
                                        <td style="border: 1px solid #666666;">Lương trách nhiệm quản lý (L2)</td>
                                        <td style="border: 1px solid #666666; text-align: right">
                                            <?php
                                            echo number_format($dataSalary->total_subsidy, 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="border: 1px solid #666666;">

                                        </td>
                                    </tr>

                                    <tr class="colspan">
                                        <td colspan="2"
                                            style="border: 1px solid #666666; font-weight: 700; text-align: right ">
                                            Lương làm việc của tháng này (L)</td>

                                        <td style="border: 1px solid #666666;  font-weight: 700; text-align: right">
                                            <?php
                                            echo number_format($dataSalary->total_salary, 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="border: 1px solid #666666; font-weight: 700">
                                            (1)
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">3</td>
                                        <td style="border: 1px solid #666666;">Lương các ngày nghỉ phép có lương
                                            (Lp) </td>
                                        <td style="border: 1px solid #666666; text-align: right">
                                            <?php
                                            echo number_format($dataSalary->leave_salary, 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="font-weight: 700;border: 1px solid #666666;">
                                            (2)
                                        </td>
                                    </tr>
                                    {{ $i = 4 }}
                                    @if ($dataSalary->project_manager_salary > 0)
                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">{{ $i }}</td>
                                        <td style="border: 1px solid #666666;">Lương quản lý dự án tháng
                                            [<?php
                                            if ($salary->month == 1) {
                                                echo '12/' . ($salary->year - 1);
                                            } else {
                                                echo $salary->month - 1 . '/' . $salary->year;
                                            }
                                            ?>
                                            ]
                                            (Lh) </td>
                                        <td style="border: 1px solid #666666; text-align: right">
                                            <?php
                                            echo number_format($dataSalary->project_manager_salary, 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="font-weight: 700;border: 1px solid #666666;">
                                        </td>
                                    </tr>
                                    {{ $i++ }}
                                    @endif;
                                    @if ($dataSalary->overtime_pay > 0)
                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">{{ $i }}</td>
                                        <td style="border: 1px solid #666666;">Tiền lương làm thêm giờ (Lt)
                                        </td>
                                        <td style="border: 1px solid #666666; text-align: right">
                                            <?php
                                            echo number_format($dataSalary->overtime_pay, 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="border: 1px solid #666666;">
                                                <?php echo $dataSalary->note_bonus_work_result ?>
                                        </td>
                                    </tr>
                                    {{ $i++ }}
                                    @endif;
                                    @if ($dataSalary->bonus_work_result > 0)
                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">{{ $i }}</td>
                                        <td style="border: 1px solid #666666;">Thưởng kết quả làm việc trong kỳ
                                            làm việc trước (Th)
                                        </td>
                                        <td style="border: 1px solid #666666; text-align: right">
                                            <?php
                                            echo number_format($dataSalary->bonus_work_result, 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="border: 1px solid #666666;">
                                        </td>
                                    </tr>
                                    {{ $i++ }}
                                    @endif;
                                    @if ($dataSalary->other_benefits > 0)
                                        <tr>
                                            <td width="auto" style="border: 1px solid #666666;">{{ $i }}</td>
                                            <td style="border: 1px solid #666666;">Trợ cấp khác</td>
                                            <td style="border: 1px solid #666666; text-align: right">
                                                    <?php
                                                    echo number_format($dataSalary->other_benefits, 0, '.', ',');
                                                    ?>
                                            </td>
                                            <td style="border: 1px solid #666666;">
                                                    <?php
                                                    echo $dataSalary->other_benefits_note;
                                                    ?>
                                            </td>
                                        </tr>
                                        {{ $i++ }}
                                    @endif
                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">{{ $i }}</td>
                                        <td style="border: 1px solid #666666;">Trích nộp bảo hiểm xã hội-y
                                            tế-thất nghiệp (Bh) </td>
                                        <td style="border: 1px solid #666666; text-align: right">
                                            (
                                            <?php
                                            echo number_format($dataSalary->insurance, 0, '.', ',');
                                            ?>
                                            )
                                        </td>
                                        <td style="border: 1px solid #666666;  font-weight: 700">
                                            (***)

                                        </td>
                                    </tr>
                                    {{ $i++ }}
                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">{{ $i }}</td>
                                        <td style="border: 1px solid #666666;">Trích quỹ công đoàn công ty (Cd) </td>
                                        <td style="border: 1px solid #666666; text-align: right">
                                            (
                                            <?php
                                            echo number_format((float)$dataSalary->union_fund, 0, '.', ',');
                                            ?>
                                            )
                                        </td>
                                        <td style="border: 1px solid #666666;  font-weight: 700">
                                            (***)
                                        </td>
                                    </tr>
                                    {{ $i++ }}
                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">{{ $i }}</td>
                                        <td style="border: 1px solid #666666;">Đã ứng trước (Lu)</td>
                                        <td style="border: 1px solid #666666; text-align: right">
                                            (
                                            <?php
                                            echo number_format($dataSalary->improvised, 0, '.', ',');
                                            ?>
                                            )
                                        </td>
                                        <td style="border: 1px solid #666666;">

                                        </td>
                                    </tr>
                                    <tr class="colspan" style="border: 1px solid #666666;">
                                        <td colspan="2"
                                            style="border: 1px solid #666666;  font-weight: 700; text-align: right">
                                            Tổng lương thực nhận</td>

                                        <td style="border: 1px solid #666666;  font-weight: 700; text-align: right">

                                            <?php
                                            echo $dataSalary->received_salary;
                                            ?>

                                        </td>
                                        <td style="border: 1px solid #666666; font-weight: 700">

                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>

                    <tfoot class="footer">
                        <tr></tr>
                        <tr>
                            <td colspan="4">
                                <p>
                                    (1) Lương được tính dựa trên ngày công làm việc thực tế là số lượng ngày
                                    công có trong tháng trừ các ngày nghỉ. Công thức L = L1 + L2
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4">
                                <p>
                                    (2) Lương các ngày nghỉ phép được nhận lương được tính dựa trên số ngày nghỉ
                                    phép có lương và mức lương trung bình của nằm làm việc trước đó. Công thức
                                    Lp = Tp/T*Lt
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4">
                                <p>
                                    (***) Dấu ngoặc () thể hiện giá trị bị trừ
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4">
                                <p>
                                    <strong>FGC Techlution</strong> xin chân thành cảm ơn sự đóng góp của
                                    {{$titleSex}}
                                    trong
                                    tháng làm việc
                                    vừa qua và
                                    mong rằng
                                    {{$titleSex}}
                                    sẽ đạt được những kết quả tốt hơn trong thời
                                    gian tới!
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2"></td>
                            <td colspan="2" style="text-align: center;">
                                <p>
                                    Vinh, ngày
                                    {{ $date->day }}
                                    tháng
                                    {{ $date->month }}
                                    năm
                                    {{ $date->year }}
                                </p>
                                <p>
                                    Tổng giám đốc
                                </p>
                            </td>
                        </tr>
                        <tr>

                        </tr>
                        <tr>
                            <td colspan="2"></td>
                            <td colspan="2" style="text-align: center;">
                                <p>
                                    Nguyễn Khánh Huy
                                </p>
                                <p>
                                    (đã ký)
                                </p>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>
    </body>

</html>
