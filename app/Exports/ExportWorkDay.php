<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ExportWorkDay implements FromView
{

    private $workDay;

    public function __construct(array $workDay)
    {
        $this->workDay = $workDay;
    }

    public function view(): View
    {
        return view('admin.exports.excel-work-day', [
            'result' => $this->workDay
        ]);
    }
}
