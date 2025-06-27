<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ReporttimeWeek extends Model
{
    use HasFactory, BaseModel;

    // public function reporttime()
    // {
    //     return $this->belongsTo('App\Models\ReporttimeWeek', 'task_id', 'id');
    // }
    protected $table = 'reporttime_weeks';
    protected $fillable = [
        'report_week_id',
        'task_id',
        'username',
        'spenttime',
        'spenttime_adjustment',
    ];

    public $timestamps = false; //if your table does not have created_at and updated_at columns.
    
   /**
     * Custom wrapper to simplify updateOrCreate by accepting one array.
     *
     * @param array $fullData
     * @return Model
     */
    public static function updateOrCreate_report(array $fullData)
    {
        // Choose which keys identify a unique row (used for lookup)
        $lookupKeys = [
           'report_week_id',
            'task_id',
            'username',
        ];

        // Split into $conditions and $updateData
        $conditions = [];
        $updates = [];
        \Log::info('Raw request data on MODELS:', $fullData);
        foreach ($fullData as $key => $value) {
            if (in_array($key, $lookupKeys)) {
                $conditions[$key] = $value;
            } else {
                $updates[$key] = $value;
            }
        }
        //updateOrCreate luon co 2 array: condition and data
        
        return self::updateOrCreate($conditions, $updates);
    }

}
