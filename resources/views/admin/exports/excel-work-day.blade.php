<table>
    <thead>
    <tr>
        <td rowspan="2" colspan="16" style="font-family: 'Times New Roman'; text-align:center; font-size: 16px;">
            <b>Ngày công của tháng</b>
        </td>
    </tr>
    <tr></tr>
    <tr>
        <td style="font-family: 'Times New Roman'; text-align:center;"><b>Tháng</b>
        <td style="font-family: 'Times New Roman'; text-align:center;"><b>Tuần</b>
        </td>
        <td style="font-family: 'Times New Roman'; text-align:center; width: 200px">
            <b> Ngày bắt đầu </b>
        </td>
        <td style="font-family: 'Times New Roman'; text-align:center;">
            <b>
                Ngày kết thúc
            </b>
        </td>
    </tr>
    </thead>
    <tbody>

    @foreach($result as $keyResult => $week)
        @foreach($week as $keyWeek => $w)
            <tr>
                <th style="text-align:center;">Tháng: {{ $keyResult }}</th>
                <th style="text-align:center;">Tuần: {{ $keyWeek }}</th>
                <td style="text-align:center;">{{ $w[array_key_first($w)]->format('d/m/Y') }}</td>
                <td style="text-align:center;">{{ end($w)->format('d/m/Y') }}</td>
            </tr>
        @endforeach
        <tr></tr>
    @endforeach


    </tbody>
</table>
