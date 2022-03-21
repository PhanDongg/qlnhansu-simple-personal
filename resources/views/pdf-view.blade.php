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
</head>

<body>
    <?php
    use Carbon\Carbon; ?>
    <div class="app">
        <div class="container">
            <div class="d-flex justify-content-end ">
                <a class="btn btn-primary" href="{{ URL::to('admin/create/export', $salary->id) }}">Export to
                    PDF</a>
            </div>
            <table style="width: 100%;" class="m-t-80" cellpadding="0">
                <thead class="header">
                    <tr>
                        <td rowspan="2" colspan="2">
                            <div class=" header-logo">
                                <img src="{{ asset('assets/image/logo-1.png') }}" alt="">
                        </td>

                        <td rowspan="3" colspan="2">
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
                        <td colspan="2">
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
                        <td colspan="4">
                            <h2>
                                <strong>
                                    Thông báo lương tháng {{ $salary->month }} - {{ $salary->year }}
                                </strong>
                            </h2>
                        </td>
                        <td></td>
                    </tr>
                </thead>
                <tbody class="content">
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
                                {{ $salary->employee->type_of_employee  }}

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
                            <p>{{ $dataSalary->work_day }}</p>

                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <p>Ngày nghỉ phép có lương (Tp)</p>
                        </td>
                        <td></td>
                        <td>
                            <p>{{ $dataSalary->paid_leave  }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <p>Ngày nghỉ không nhận lương (Tk)</p>
                        </td>
                        <td></td>
                        <td>
                            <p>{{ $dataSalary->unpaid_leave  }}</p>

                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <p>Mức lương trung bình của năm làm việc trước (Lt)</p>
                        </td>
                        <td></td>
                        <td>
                            <p>{{ number_format($dataSalary->salary_last_year , 0, '.', ',') }}</p>
                        </td>
                    </tr>
                    <tr>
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
                            <table border="1" width="100%" cellpadding="5" class="table">
                                <tr>
                                    <th style="text-align: center; width: 50px;">TT</th>
                                    <th>
                                        Nội dung
                                    </th>
                                    <th>
                                        Số tiền
                                    </th>
                                    <th>
                                        Ghi chú
                                    </th>
                                </tr>
                                <tbody>

                                    <tr>
                                        <td width="auto">1</td>
                                        <td>Lương chuyên môn (L1) (Học Việc)</td>
                                        <td>
                                            <?php
                                            echo number_format($dataSalary->month_salary , 0, '.', ',');
                                            ?>
                                        </td>
                                        <td>

                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="auto">2</td>
                                        <td>Lương trách nhiệm quản lý </td>
                                        <td>
                                            <?php
                                            echo number_format($dataSalary->subsidy , 0, '.', ',');
                                            ?>
                                        </td>
                                        <td>

                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="auto">3</td>
                                        <td>Lương bị trừ ngày nghỉ </td>
                                        <td>
                                            <?php
                                            echo number_format($dataSalary->holiday_salary , 0, '.', ',');
                                            ?>
                                        </td>
                                        <td>
                                            {{ $dataSalary->unpaid_leave  }} ngày nghỉ trên
                                            {{ $dataSalary->work_day  }} ngày công
                                        </td>
                                    </tr>
                                    <tr class="colspan">
                                        <td colspan="2">Lương làm việc của tháng này (L)</td>

                                        <td>
                                            <?php
                                            echo number_format($dataSalary->total_salary , 0, '.', ',');
                                            ?>
                                        </td>
                                        <td>
                                            (*)
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="auto">5</td>
                                        <td>Lương các ngày nghỉ phép có lương (Lp) </td>
                                        <td>
                                            <?php
                                            echo number_format($dataSalary->leave_salary , 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="font-weight: 700;">
                                            (**)
                                        </td>
                                    </tr>

                                    <tr>
                                        <td width="auto">6</td>
                                        <td>Lương làm thêm giờ tháng
                                            <?php
                                            if ($salary->month == 1) {
                                                echo 12;
                                            } else {
                                                echo $salary->month - 1;
                                            }
                                            ?>
                                            (H1)</td>
                                        <td>
                                            <?php
                                            echo number_format($dataSalary->overtime_pay_h1 , 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="font-weight: 700;">
                                            (**)
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="auto">7</td>
                                        <td>Lương làm thêm giờ tháng
                                            <?php
                                            if ($salary->month == 1) {
                                                echo 11;
                                            }
                                            else if ($salary->month == 2) {
                                                echo 12;
                                            }
                                            else {
                                                echo $salary->month - 2;
                                            }
                                             ?> (H2)</td>
                                        <td>
                                            <?php
                                            echo number_format($dataSalary->overtime_pay_h2 , 0, '.', ',');
                                            ?>
                                        </td>
                                        <td style="font-weight: 700;">
                                            (**)
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="auto">8</td>
                                        <td>Thưởng kết quả làm việc trong kỳ làm việc trước (Th)
                                        </td>
                                        <td>
                                            <?php
                                            echo number_format($dataSalary->bonus_work_result , 0, '.', ',');
                                            ?>
                                        </td>
                                        <td>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="auto">9</td>
                                        <td>Trích nộp bảo hiểm xã hội-y tế-thất nghiệp (Bh) </td>
                                        <td>
                                            <?php
                                            echo number_format($dataSalary->insurance , 0, '.', ',');
                                            ?>
                                        </td>
                                        <td>
                                            (***)

                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="auto">10</td>
                                        <td>Trích quỹ công đoàn công ty (Cd) </td>
                                        <td>
                                            (
                                            <?php
                                            echo number_format($dataSalary->union_fund , 0, '.', ',');
                                            ?>
                                            )
                                        </td>
                                        <td>
                                            (***)
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="auto">11</td>
                                        <td>Đã ứng </td>
                                        <td>
                                            (
                                            <?php
                                            echo number_format($dataSalary->improvised , 0, '.', ',');
                                            ?>
                                            )
                                        </td>
                                        <td>

                                        </td>
                                    </tr>
                                    <tr class="colspan">
                                        <td colspan="2">Tổng lương thực nhận</td>

                                        <td>
                                            (
                                            <?php
                                            echo $dataSalary->received_salary ;
                                            ?>
                                            )
                                        </td>
                                        <td>

                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </tbody>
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
                                ?> tháng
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
