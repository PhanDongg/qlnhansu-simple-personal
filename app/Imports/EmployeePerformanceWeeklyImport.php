<?php

namespace App\Imports;

use App\Models\EmployeePerformanceWeekly;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use function PHPUnit\Framework\throwException;

class EmployeePerformanceWeeklyImport implements ToCollection
{

    protected $week;

    protected $month;

    protected $year;

    protected $customerType;

    protected $reportCreator;

    public function __construct($week, $month, $year,$customerType,$reportCreator)
    {
        $this->week = $week;
        $this->month = $month;
        $this->year = $year;
        $this->customerType = $customerType;
        $this->reportCreator = $reportCreator;
    }

    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection)
    {
        $listData = $collection->toArray();
        $header = array_shift($listData);
        array_pop($listData);
        $keyOfUserName = array_search('Username', $header);
        $keyOfUserName = !empty($keyOfUserName)?$keyOfUserName:array_search('User', $header);

        if(empty($keyOfUserName)){
            throw new \Exception('Key of User is empty.');
        }
        $checkFile = false;
        if($this->reportCreator == 'reporttime'){
            $keyOfUserTime = array_search('User Time', $header);
            $checkFile = array_search('FGC-Spent_time-Adjustment', $header);
        }else{
            $keyOfUserTime = array_search('FGC-Spent_time-Adjustment', $header);
        }

        if(empty($keyOfUserTime) || $checkFile){
            throw new \Exception('Key of User Time is empty.');
        }

        $userReport = [];

        $levelKeys = [];
        for ($i = 1; $i <= 5; $i++) {
            $idx = array_search("Level {$i}", $header);
            if ($idx !== false) {
                $levelKeys[] = $idx;
            }
        }

        foreach ($listData as $item) {
            $userName = $item[$keyOfUserName];
            $sumLevels = 0.0;
            foreach ($levelKeys as $col) {
                $sumLevels += (float) ($item[$col] ?? 0);
            }

            if (!isset($userReport[$userName])) {
                $userReport[$userName] = 0;
            }

            $userReport[$userName] += $sumLevels;
        }

        if (empty($userReport)) return;

        foreach ($userReport as $key => $value){
            $this->saveRecord($key, $value);
        }

    }

    public function saveRecord($name , $value){

        $employeePerformanceWeekly = EmployeePerformanceWeekly::where([
            ['name', $name],
            ['month', $this->month],
            ['year', $this->year]])->first();

        if (empty($employeePerformanceWeekly)){
            $employeePerformanceWeekly = new EmployeePerformanceWeekly();
            $employeePerformanceWeekly['month'] = $this->month;
            $employeePerformanceWeekly['year'] = $this->year;
            $employeePerformanceWeekly['name'] = $name;
        }

        $employeePerformanceWeekly[ "w{$this->week}_{$this->customerType}_{$this->reportCreator}"] = $value;

        $employeePerformanceWeekly->save();
    }
}
