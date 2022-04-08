Đối với bảng customers:
Cột khách hàng tiềm năng (potential):   Giá trị 0 = không tiềm năng
                                        Giá trị 1 = tiềm năng

Cột tệp khách hàng (file):  Giá trị 0: trong nước
                            Giá trị 1: quốc tế

Bảng debts: 
Cột kiểu thanh toán (pay_type): 0 = Trọn gói || 1 = theo tháng || 2 = theo quý || 3 = theo năm
Cột trạng thái (status): 0 = đóng || 1 = mở 
Cột paid (trạng thái trả): 0 = Chưa hoàn thành || 1 = Đã hoàn thành

bảng debt_pay:
Cột pay_type: 0 - tiền mặt || 1 - chuyển khoản
cột status: 0 - chưa duyệt || 1 - Đã duyệt



Trong model, muốn apply scope vào các truy vấn, ở class của model, ta use thêm 1 tham số là BaseModel 
