<?php

namespace App\Exports;

use App\Models\Employee;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ReportExport implements FromView
{
    public function __construct(
        private $report,
        private Employee $employee,
        private string $startDate,
        private string $endDate,
    ) {}

    public function view(): View
    {
        return view('employees.employee_report_xcl', [
            'report'    => $this->report,
            'employee'  => $this->employee,
            'startDate' => $this->startDate,
            'endDate'   => $this->endDate,
        ]);
    }
}