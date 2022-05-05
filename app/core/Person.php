<?php

namespace app\core;
use App;
use App\Models\Holiday;

class Person {

     /**
     * Fgc constructor.
     */
    public function __construct()
    {
        //
    }

    /**
     * check for valid date
     * @param  $date
     * @return bool
     */

     public static function is_date($date) {
         dd("hello");
        $check = Holiday::where('applicable_date', '=', $date)->get();
        if(count($check)) {
            return true;
        }
        return false;
     }
}
