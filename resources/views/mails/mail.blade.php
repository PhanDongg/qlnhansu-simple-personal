<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta yeare="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông báo lương</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="./assets/css/styles.css">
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
    ?>
    <div class="app">
        <div class="container">
            <table style="width: 100%;" class="m-t-80 " cellpadding="-0">
                <tr>
                    <td rowspan="2" colspan="2">
                        <div class="  header-logo">
                            <img src="./assets/image/logo-1.png" style="width: 200px;" alt="">
                    </td>

                    <td rowspan="3" colspan="2" style="text-align: center">
                        <div class="header-text">
                            <div class="header-text-heading">
                                <h2>
                                    <strong>
                                        Cộng hòa xã hội chủ nghĩa việt year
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
                                        <?php
                                        echo Carbon::now()->day;
                                        ?>
                                    </span>
                                    tháng
                                    <span>
                                        <?php
                                        echo Carbon::now()->month;
                                        ?>
                                    </span>
                                    năm
                                    <?php
                                    echo Carbon::now()->year;
                                    ?>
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
                                Thông báo lương tháng {{ $month }} - {{ $year }}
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
                                    Kính gửi anh:
                                </strong>
                            </i>
                        </td>
                        <td>
                            <p>
                                <strong>
                                    {{ $name }}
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
                                {{ $type_of_employee  }}
                            </p>
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr></tr>
                    <tr>
                        <td colspan="4">
                            <p>
                                <strong>FGC Techlution</strong> xin trân trọng thông báo chi tiết lương tháng {{ $month }} năm {{ $year }}
                                của anh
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
                                {{ $work_day  }}</p>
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
                                {{ $paid_leave  }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <p>Ngày nghỉ không nhận lương (Tk)</p>
                        </td>
                        <td></td>
                        <td>
                            <p>
                                {{ $unpaid_leave  }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <p>Mức lương trung bình của năm làm việc trước (Lt)</p>
                        </td>
                        <td></td>
                        <td>
                            <p>{{number_format($salary_last_year , 0,'.',',')}}</p>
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
                                    <th style="text-align: center; width: 50px; border: 1px solid #666666; ">TT</th>
                                    <th style="border: 1px solid #666666;">
                                        Nội dung
                                    </th>
                                    <th style="border: 1px solid #666666;">
                                        Số tiền
                                    </th>
                                    <th style="border: 1px solid #666666;">
                                        Ghi chú
                                    </th>
                                </tr>
                                <tbody>

                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">1</td>
                                        <td style="border: 1px solid #666666;">Lương chuyên môn (L1) </td>
                                        <td style="border: 1px solid #666666;">
                                            <?php
                                            echo number_format($month_salary , 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="border: 1px solid #666666;">

                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">2</td>
                                        <td style="border: 1px solid #666666;">Lương trách nhiệm quản lý</td>
                                        <td style="border: 1px solid #666666;">
                                            <?php
                                            echo number_format($subsidy , 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="border: 1px solid #666666;">

                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">3</td>
                                        <td style="border: 1px solid #666666;">Lương bị trừ ngày nghỉ </td>
                                        <td style="border: 1px solid #666666;">
                                            <?php
                                            echo number_format($holiday_salary , 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="border: 1px solid #666666;">
                                            {{ $unpaid_leave  }} ngày nghỉ trên
                                            {{ $work_day  }} ngày công
                                        </td>
                                    </tr>
                                    <tr class="colspan">
                                        <td colspan="2"
                                            style="border: 1px solid #666666; font-weight: 700; text-align: right ">
                                            Lương làm việc của tháng này (L)</td>

                                        <td style="border: 1px solid #666666;  font-weight: 700">
                                            <?php
                                            echo number_format($total_salary , 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="border: 1px solid #666666; font-weight: 700">
                                            (*)
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">4</td>
                                        <td style="border: 1px solid #666666;">Lương các ngày nghỉ phép có lương
                                            (Lp) </td>
                                        <td style="border: 1px solid #666666;">
                                            <?php
                                            echo number_format($leave_salary , 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="font-weight: 700;border: 1px solid #666666;">
                                            (**)
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">5</td>
                                        <td style="border: 1px solid #666666;">Lương quản lý dự án Tháng
                                            [<?php
                                            if ($month == 1) {
                                                echo 12;
                                            } else {
                                                echo $month - 1;
                                            }
                                            ?>] -
                                            [
                                                {{$year}}
                                            ]
                                            (Lh)</td>
                                        <td style="border: 1px solid #666666;">
                                            <?php
                                            echo number_format($project_manager_salary , 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="font-weight: 700;border: 1px solid #666666;">
                                            (**)
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">6</td>
                                        <td style="border: 1px solid #666666;">Tiền lương làm thêm giờ (Lt)</td>
                                        <td style="border: 1px solid #666666;">
                                            <?php
                                            echo number_format($overtime_pay , 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="font-weight: 700;border: 1px solid #666666;">
                                            (**)
                                        </td>
                                    </tr>
                                    {{-- <tr>
                                        <td width="auto" style="border: 1px solid #666666;">8</td>
                                        <td style="border: 1px solid #666666;">Thưởng kết quả làm việc trong kỳ
                                            làm việc trước (Th)
                                        </td>
                                        <td style="border: 1px solid #666666;">
                                            <?php
                                            echo number_format($thuong_ky_truoc, 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="border: 1px solid #666666;">
                                        </td>
                                    </tr> --}}
                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">7</td>
                                        <td style="border: 1px solid #666666;">Trích nộp bảo hiểm xã hội-y
                                            tế-thất nghiệp (Bh) </td>
                                        <td style="border: 1px solid #666666;">
                                            <?php
                                            echo number_format($insurance , 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="border: 1px solid #666666;  font-weight: 700">
                                            (***)

                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">8</td>
                                        <td style="border: 1px solid #666666;">Trích quỹ công đoàn công ty (Cd) </td>
                                        <td style="border: 1px solid #666666;">
                                            (
                                            <?php
                                            echo number_format($union_fund , 0, '.', ',');
                                            ?>
                                            )
                                        </td>
                                        <td style="border: 1px solid #666666;  font-weight: 700">
                                            (***)
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="auto" style="border: 1px solid #666666;">9</td>
                                        <td style="border: 1px solid #666666;">Đã ứng </td>
                                        <td style="border: 1px solid #666666;">
                                            (
                                                <?php
                                                echo number_format($improvised , 0, '.', ',');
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

                                        <td style="border: 1px solid #666666;  font-weight: 700">

                                                <?php
                                                echo $received_salary ;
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
                                (*) Lương được tính dựa trên ngày công làm việc thực tế là số lượng ngày công
                                có trong tháng
                                trừ các ngày nghỉ. Công thức L = (T-Tp-Tk)/T*(L1+L2)
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4">
                            <p>
                                (**) Lương các ngày nghỉ phép được nhận lương được tính dựa trên số ngày
                                nghỉ phép có lương
                                và mức lương trung bình của nằm làm việc trước đó. Công thức Lp = Tp/T*Lt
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
                                <strong>FGC Techlution</strong> xin chân thành cảm ơn sự đóng góp của anh trong
                                tháng làm việc
                                vừa qua và
                                mong rằng anh sẽ đạt được những kết quả tốt hơn trong thời gian tới!
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2"></td>
                        <td colspan="2" style="text-align: center;">
                            <p>
                                Vinh, ngày
                                <?php

                                echo Carbon::now()->day;
                                ?>
                                tháng
                                <?php

                                echo Carbon::now()->month;
                                ?>
                                năm
                                <?php

                                echo Carbon::now()->year;
                                ?>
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
