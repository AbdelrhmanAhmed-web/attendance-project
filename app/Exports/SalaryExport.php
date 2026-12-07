<?php

namespace App\Exports;

use App\Models\Employee;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class SalaryExport implements FromView
{
    public function __construct(
        private Employee $employee,
        private string $startDate,
        private string $endDate,
        private array $salary,
    ) {}

    public function view(): View
    {
        return view('employees.salary_report_excel', array_merge($this->salary, [
            'employee'  => $this->employee,
            'startDate' => $this->startDate,
            'endDate'   => $this->endDate,
        ]));
    }
}