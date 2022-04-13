<?php

namespace App\Helpers;
class Helper
{
    public static function renderSelect($name,$valueOptions,$valueSelected,$validate,$tabIndex=0,$class=""){
        ob_start();
        ?>
        <select name="<?php echo $name; ?>" <?php echo $validate;?> tabindex="<?php echo $tabIndex; ?>" class="<?php echo $class; ?>">
            <?php foreach($valueOptions as $item):?>
            <option value="<?php echo $item['value']?>" <?php if($item['value']==$valueSelected): echo "selected"; endif;?>><?php echo $item['title']?></option>
            <?php endforeach;?>
        </select>
        <?php
        return ob_get_clean();
    }

    /**
     * Render select package
     */
    public static function renderSelectPackage($name,$valueSelected,$validate,$class,$tabIndex=0){
        $arrayPackage = [
            ['value'=>'','title'=>'----'],
            ['value'=>'0','title'=>'Trọn gói'],
            ['value'=>'1','title'=>'Theo tháng'],
            ['value'=>'2','title'=>'Theo quý'],
            ['value'=>'3','title'=>'Theo năm'],
        ];
        return self::renderSelect($name,$arrayPackage,$valueSelected,$validate,$tabIndex,$class);
    }

    /**
     * Render select status
    */
    public static function renderSelectStatus($name,$valueSelected,$validate,$class,$tabIndex=0){
        $arrayStatus = [
            ['value'=>'','title'=>'----'],
            ['value'=>'0','title'=>'Đóng'],
            ['value'=>'1','title'=>'Mở']
        ];
        return self::renderSelect($name,$arrayStatus,$valueSelected,$validate,$tabIndex,$class);
    }
    public static function renderSelectPayment($name, $valueSelected, $validate, $class, $tabIndex = 0)
    {
        $arrayStatus = [
            ['value' => '', 'title' => '----'],
            ['value' => '0', 'title' => 'Chưa hoàn thành'],
            ['value' => '1', 'title' => 'Đã hoàn thành']
        ];
        return self::renderSelect($name, $arrayStatus, $valueSelected, $validate, $tabIndex, $class);
    }

    /**
     * Render select status employee
     */
    public static function renderStatusEmployee($name,$valueSelected,$validate,$class,$tabIndex){
        $arrayStatus = [
            ['value'=>'','title'=>'--Mặc định--'],
            ['value'=>'Đang làm việc','title'=>'Đang làm việc'],
            ['value'=>'Đã nghỉ việc','title'=>'Đã nghỉ việc']
        ];
        return self::renderSelect($name,$arrayStatus,$valueSelected,$validate,$tabIndex,$class);
    }

    public static function renderSelectEmployee($name,$valueOptions,$valueSelected,$validate,$class,$tabIndex){
         $arraySelect[]  = ['value'=>'','title'=>'--Chọn nhân viên--'];
         foreach ($valueOptions as $key => $value) {
            $arraySelect[] = ['value'=>$value->name,'title'=>$value->name];
         }
         return self::renderSelect($name,$arraySelect,$valueSelected,$validate,$tabIndex,$class);
    }

    // render status salary
    public static function renderStatusSalary($name,$valueSelected,$validate,$class,$tabIndex){
        $arrayStatus = [
            ['value'=>'','title'=>'--Mặc định--'],
            ['value'=>'1','title'=>'Đã duyệt'],
            ['value'=>'0','title'=>'Chưa duyệt']
        ];
        return self::renderSelect($name,$arrayStatus,$valueSelected,$validate,$tabIndex,$class);
    }

}
