<table>
    <thead>
        <tr>
            <th>Họ Tên</th>
            <th>Thời Gian Nghỉ</th>
            <th>Số Ngày Nghỉ</th>
            <th>Chế Độ Thai Sản</th>
            <th>Lý Do Nghỉ</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($timekeeps as $tk)
            <tr>
                <td>{{ $tk->employee->name }}</td>
                <td>{{ date('d/m/Y', strtotime($tk->break_time)) }}</td>
                <td>{{ $tk->number_days_off }}</td>
                <td>{{ $tk->maternity }}</td>
                <td>{{ $tk->reason_for_leave }}</td>
            </tr>
        @endforeach
    </tbody>
    <tr>
        <td>Tổng số ngày nghỉ: ({{ $count }})</td>
    </tr>
</table>


