<?php

namespace App\Http\Controllers;

use App\Models\LuongThang;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class PDFController extends Controller
{
    protected $PDF;
    public function __construct(PDF $PDF)
    {
        $this->PDF = $PDF;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        return view('pdf-view');
    }

    public function sendMail($id) {
        $luongthang = LuongThang::find($id);
        $data_luong = json_decode($luongthang->data_luong);
        $data["email"] = $luongthang->nhanvien->email;
        $data["thang"] = $luongthang->thang;
        $data["ho_ten"] = $luongthang->nhanvien->ho_ten;
        $data["loai_nhan_vien"] = $luongthang->nhanvien->loai_nhan_vien;
        $data["nam"] = $luongthang->nam;
        $data["ngay_cong"] = $data_luong->ngay_cong;
        $data["ngay_nghi_co_luong"] = $data_luong->ngay_nghi_co_luong;
        $data["ngay_nghi_khong_luong"] = $data_luong->ngay_nghi_khong_luong;
        $data["luong_thang"] = $data_luong->luong_thang;
        $data["tro_cap_quan_ly"] = $data_luong->tro_cap_quan_ly;
        $data["luong_nghi_phep"] = $data_luong->luong_nghi_phep;
        $data["hoa_hong_thang_5"] = $data_luong->hoa_hong_thang_5;
        $data["hoa_hong_thang_6"] = $data_luong->hoa_hong_thang_6;
        $data["thuong_ky_truoc"] = $data_luong->thuong_ky_truoc;
        $data["da_ung"] = $data_luong->da_ung;
        $data["luong_tru_ngay_nghi"] = $data_luong->luong_tru_ngay_nghi;
        $data["bao_hiem"] = $data_luong->bao_hiem;
        $data["quy_cong_doan"] = $data_luong->quy_cong_doan;
        $data["tong_luong"] = $data_luong->tong_luong;
        $data["luong_duoc_nhan"] = $data_luong->luong_duoc_nhan;
        $data["luong_tb_nam_truoc"] = $data_luong->luong_tb_nam_truoc;
        $data["body"] = "This is Demo";
        $thang = $luongthang->thang;
        $nam = $luongthang->nam;
        $ho_ten = $luongthang->nhanvien->ho_ten;
        $pdf = PDF::loadView('mails.mail',  $data)->setOptions(['defaultFont' => 'sans-serif']);
        $title = "Thông báo lương tháng $thang/$nam";
        $noti = "thong-bao-luong.$thang$nam-$ho_ten.pdf";
        try {
            Mail::send('sendMails',$data,function($message)  use($data, $pdf,$noti,$title) {
                $message->to($data['email'])
                        ->subject($title)
                        ->attachData($pdf->output(), "$noti");
            });
            return redirect()->back()->with('thanhcong', 'Gửi mail thành công');
        }
        catch (\Exception $e){
            throw $e;
            return redirect()->back()->with('thanhcong', 'Gửi mail không thành công');;
        }
    }
}
