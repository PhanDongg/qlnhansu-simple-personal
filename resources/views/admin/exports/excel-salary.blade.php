<table>
    <thead>
        <tr>
            <td rowspan="2" colspan="16" style="font-family: 'Times New Roman'; text-align:center; font-size: 16px;">
                <b >Danh sách lương nhân viên tháng {{ $month }} năm {{ $year }}</b>
            </td>
        </tr>
        <tr></tr>
        <tr>
            <td style="font-family: 'Times New Roman'; text-align:center;"><b>STT</b>
            </td>
            <td style="font-family: 'Times New Roman'; text-align:center; width: 200px">
                <b> Họ Tên</b>
            </td>
            <td style="font-family: 'Times New Roman'; text-align:center;">
                <b>
                    T
                </b>
            </td>
            <td style="font-family: 'Times New Roman'; text-align:center;">
                <b> Tp</b>
            </td>
            <td style="font-family: 'Times New Roman'; text-align:center;">
                <b> Tn</b>
            </td>
            <td style="font-family: 'Times New Roman'; text-align:center;">
                <b> Lt</b>
            </td>
            <td style="font-family: 'Times New Roman'; text-align:center;  width: 100px">
                <b> L1</b>
            </td>
            <td style="font-family: 'Times New Roman'; text-align:center;  width: 50px">
                <b>L2</b>
            </td>
            <td style="font-family: 'Times New Roman'; text-align:center;  width: 50px">
                <b>Lp</b>
            </td>
            <td style="font-family: 'Times New Roman'; text-align:center;  width: 70px">
                <b>Lh</b>
            </td>
            <td style="font-family: 'Times New Roman'; text-align:center;  width: 70px">
                <b> Lt</b>
            </td>
            <td style="font-family: 'Times New Roman'; text-align:center;  width: 70px">
                <b> Th</b>
            </td>
            <td style="font-family: 'Times New Roman'; text-align:center;">
                <b>Bh</b>
            </td>
            <td style="font-family: 'Times New Roman'; text-align:center;">
                <b>Cd</b>
            </td>
            <td style="font-family: 'Times New Roman'; text-align:center; width: 100px">
                <b>Lu</b>
            </td>
            <td style="font-family: 'Times New Roman'; text-align:center; width: 150px">
                <b>Tổng thực nhận</b>
            </td>
        </tr>
    </thead>
    <tbody>
        <?php
            $total_cost = 0;
        ?>
        @foreach ($salary as $sa)
            <?php
            $data_salary = json_decode($sa->data_salary);
            ?>
            <tr>
                <th style="text-align:center;">{{ $loop->index + 1 }}</th>
                <td style="text-align:center;">{{ $sa->employee->name }}</td>
                <td style="text-align:center;">{{ $data_salary->work_day }}</td>
                <td style="text-align:center;">{{ $data_salary->paid_leave }}</td>
                <td style="text-align:center;">{{ $data_salary->unpaid_leave }}</td>
                <td style="text-align:center;">{{ number_format($data_salary->salary_last_year, 0, '.', ',') }}</td>
                <td style="text-align:center;">{{ number_format($data_salary->month_salary, 0, '.', ',') }}</td>
                <td style="text-align:center;">{{ number_format($data_salary->total_subsidy, 0, '.', ',') }}</td>
                <td style="text-align:center;">{{ number_format($data_salary->leave_salary, 0, '.', ',') }}</td>
                <td style="text-align:center;">{{ number_format($data_salary->project_manager_salary, 0, '.', ',') }}
                </td>
                <td style="text-align:center;">{{ number_format($data_salary->overtime_pay, 0, '.', ',') }}</td>
                <td style="text-align:center;">{{ number_format($data_salary->bonus_work_result, 0, '.', ',') }}</td>
                <td style="text-align:center;">{{ number_format($data_salary->insurance, 0, '.', ',') }}</td>
                <td style="text-align:center;">{{ number_format($data_salary->union_fund, 0, '.', ',') }}</td>
                <td style="text-align:center;">{{ number_format($data_salary->improvised, 0, '.', ',') }}</td>
                <td style="text-align:center;">{{ $data_salary->received_salary }}</td>

                <?php
                $total_cost += str_replace(',', '', $data_salary->received_salary);

                ?>
            </tr>
        @endforeach
        <tr>
            <td colspan="15" style="text-align: right;">
                <b>Tổng chi phí lương</b>
            </td>
            <td style="text-align: center">
                <b> {{ number_format($total_cost, 0, '.', ',') }}</b>
            </td>
        </tr>
        <tr></tr>
        <tr>
            <td style="text-align: center" colspan="4">
                <b>Trong đó</b>
            </td>
        </tr>
        <tr>
            <td style="text-align: center">
                <b>(T)</b>
            </td>
            <td colspan="3">Tổng số ngày công trong tháng</td>
        </tr>
        <tr>
            <td style="text-align: center">
                <b>(Tp)</b>
            </td>
            <td colspan="3">Ngày nghỉ phép có lương</td>
        </tr>
        <tr>
            <td style="text-align: center">
                <b>(Tn)</b>
            </td>
            <td colspan="3">Ngày nghỉ phép không nhận lương</td>
        </tr>
        <tr>
            <td style="text-align: center">
                <b>(Lt)</b>
            </td>
            <td colspan="3">Lương trung binh của năm trước</td>
        </tr>
        <tr>
            <td style="text-align: center">
                <b>(L1)</b>
            </td>
            <td colspan="3">Lương chuyên môn</td>
        </tr>
        <tr>
            <td style="text-align: center">
                <b>(L2)</b>
            </td>
            <td colspan="3">Lương trách nhiệm quản lý</td>
        </tr>
        <tr>
            <td style="text-align: center">
                <b>(Lp)</b>
            </td>
            <td colspan="3">Lương các ngày nghỉ phép có lương</td>
        </tr>
        <tr>
            <td style="text-align: center">
                <b>(Lh)</b>
            </td>
            <td colspan="3">Luong quản lý dự án của tháng trước</td>
        </tr>
        <tr>
            <td style="text-align: center">
                <b>(Lt)</b>
            </td>
            <td colspan="3">Lương làm thêm giờ</td>
        </tr>
        <tr>
            <td style="text-align: center">
                <b>(Th)</b>
            </td>
            <td colspan="3">Thưởng kết quả làm việc kì trước</td>
        </tr>
        <tr>
            <td style="text-align: center">
                <b>(Bh)</b>
            </td>
            <td colspan="3">Trích nộp bảo hiểm xã hội - y tế - thất nghiệp</td>
        </tr>
        <tr>
            <td style="text-align: center">
                <b>(Cd)</b>
            </td>
            <td colspan="3">Trích quỹ công đoàn công ty</td>
        </tr>
        <tr>
            <td style="text-align: center">
                <b>(Lu)</b>
            </td>
            <td colspan="3">Đã ứng trước</td>
        </tr>
    </tbody>
</table>
