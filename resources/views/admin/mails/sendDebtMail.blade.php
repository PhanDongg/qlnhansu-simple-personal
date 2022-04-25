<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Mail thông báo công nợ</title>
        <style>
            .mail {
                display: flex;
                justify-content: center;
                height: 100vh;
                color: #000
            }
            .container {
                border-radius: 10px;
                box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
                padding: 20px;
            }

            table {
                width: 100%;
                font-size: 18px;
            }
            td, th {
                border: 1px solid #999;
                padding: 10px;
                margin: 0;
                text-align: left;

            }
        </style>
    </head>
    <body>
        <div class="mail" style="display: flex; justify-content: center">
            <div class="container">
                <div class="mail__inner">
                    <div class="mail__inner__title">
                        <h1>
                            Hi, <span> {{$name}} </span>
                        </h1>
                    </div>
                    <div class="mail__inner__noty">
                        <h3>
                            Chúng tôi kiểm tra công nợ định kỳ và nhận thấy quý
                            khách còn nợ các khoản sau:
                        </h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table-border">
                            <thead>
                                <th>
                                    #
                                </th>
                                <th>
                                    Tên sản phẩm
                                </th>
                                <th>
                                    Tổng tiền phải trả (VNĐ)
                                </th>
                                <th>
                                   Đã trả (VNĐ)
                                </th>
                                <th>
                                    Còn lại (VNĐ)
                                </th>
                            </thead>
                            <tbody>

                            @foreach ($debts as $index => $debt )
                                <tr>
                                    <td>
                                        {{$index}}
                                    </td>
                                    <td>
                                        {{ $debt->product_name }}
                                    </td>
                                    <td>
                                        {{ number_format($debt->total_price) }}
                                    </td>
                                    <td>
                                        {{ number_format($debt->debtPaymentLogProduct->sum('money')) }}
                                    </td>
                                    <td>
                                       {{ number_format( $debt->total_price-$debt->debtPaymentLogProduct->sum('money')) }}
                                    </td>
                                </tr>
                            @endforeach

                                <tr>
                                    <td colspan="4">
                                        Tổng tiền
                                    </td>
                                    <td>
                                         {{ number_format($total_debt-$total_paid) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mail__inner__noty">
                        <h3>
                           Quý khách vui lòng thanh toán đúng hạn để được sử dụng dịch vụ tốt nhất của chúng tôi. Xin cảm ơn
                        </h3>
                    </div>
                </div>
            </div>
        </div>

    </body>
</html>
