<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Thông báo review lương</title>
</head>
<body>
    <p>FGC Techlution gửi tới {{ $manageReview->employee->sex == 'Nu' ? 'chị':'anh' }} kết quả làm việc kỳ vừa qua</p>
    <p>
        Cảm ơn {{ $manageReview->employee->sex == 'Nu' ? 'chị':'anh' }} đã nỗ lực trong thời gian qua. Và hy vọng {{ $manageReview->employee->sex == 'Nu' ? 'chị':'anh' }} sẽ đạt được kết quả tốt hơn trong thời gian tới
    </p>
    <p>Trân Trọng!</p>
</body>
</html>
