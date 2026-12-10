<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use App\Models\xmlFile;
use Carbon\Carbon;
use App\checktype;
use Barryvdh\DomPDF\Facade\Pdf;
use App\DelayCases;
use App\EarlyLeave;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReportExport;
use App\Exports\SalaryExport;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $employees = Employee::all();
        $search = trim((string) $request->input('search', ''));

        $employees = Employee::when($search !== '', function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('pin', 'like', "%{$search}%");
            });
        })->get();

        return view('employees.index', compact('employees', 'search'));
    
    }

    public function upload_file(){
        return view('employees.upload_file_xml');
    }

    // public function store_upload_file(Request $request){
    //     $request->validate([
    //         'upload-xml' => 'required|file|mimes:xml|max:2048',
    //     ]);

    //     $xml = simplexml_load_file($request->file('upload-xml')->getRealPath());
        
    //     if(!$xml){
    //         return back()->withErrors(['upload-xml'=>'File not correct']);
    //     }

    //     $rows = $xml->ROW ?? $xml->xpath('//ROW');

    //     $errors_in_date=0;
    //     $added = 0;
    //     $duplicated = 0;

    //     foreach($rows as $row){
    //         $attrs = $row->attributes();

    //         $type = \App\checktype::check_type_clean((string) ($attrs['checktype'] ?? ''));

    //         $pin = trim((string) ($attrs['Pin'] ?? ''));
    //         if ($pin === '') {
    //             continue;
    //         }

            
    //         Employee::firstOrCreate(
    //             ['pin' => $pin],
    //             ['salary' => fake()->randomFloat(2,3000,15000)]
    //         );

    //         try{
    //         $rowData = trim((string) ($attrs["sDate"]?? ""));
    //         $sDate = $rowData? \Carbon\Carbon::createFromFormat('d/m/Y',$rowData)->format('Y-m-d') : null;
    //         }catch(\Exception $e){
    //             $errors_in_date++;
    //             continue;
    //         }
            
    //         $rowTime = trim((string) ($attrs['sTime']??""));
    //         $sTime = $rowTime ? \Carbon\Carbon::parse($rowTime)->format('H:i:s') : null;
            
    //         $punsh = xmlFile::firstOrCreate([
    //             'pin' => trim((string) ($attrs['Pin']??'')),
    //             's_time' => $sTime,
    //             's_date' => $sDate,],
    //             [
    //             'machine_name' => trim((string) ($attrs['MachineName']??'')),
    //             'check_type'  => $type ? $type->value : strtoupper(trim((string) ($attrs['checktype']??''))),
    //             'sensor_id'  => trim((string) ($attrs['sensorid'] ?? '')),
    //             ]
    //         );
    //         if($punsh->wasRecentlyCreated){
    //             $added++;
    //         }
    //         else{
    //             $duplicated++;
    //         }
    //     }

    //     if($added===0 && $duplicated > 0){
    //         return back()->withErrors(['upload-xml'=>'This file was already uploaded.']);
    //     }
    //     return back()->with('success',"File Uploaded and saved Succsesfully,Added : $added | Any Duplicataes? : $duplicated | Number of wrong dates : $errors_in_date");
    // }

    public function report(Employee $employee) {

        return view('employees.report', compact('employee'));
    }

    private function buildAttendanceData(Employee $employee, string $startDate, string $endDate):array{

        $punsh=xmlFile::where('pin',$employee->pin)->whereBetween('s_date',[$startDate,$endDate])
                        ->orderBy('s_date')->orderBy('s_time')->get()->groupBy('s_date');

        $total_over_time = 0;
        $total_deduction = 0;
        

        $report = $punsh->map(function($each_day_punch,$date) use (&$total_deduction, &$total_over_time){
            $cleaned_punch = $each_day_punch->map(function($punch){
                $time = Carbon::parse($punch->s_time);
                $after_noon = Carbon::parse('13:00:00');
                $punch->check_type = $time->lessThan($after_noon) ? 'I' : "O" ;
                return $punch;
            });

            $in_punch = $cleaned_punch->where('check_type','I')->pluck('s_time');
            $out_punch = $cleaned_punch->where('check_type','O')->pluck('s_time');

            $work_start = Carbon::parse('08:00:00');
            $work_end = Carbon::parse('17:00:00');
            $over_time_min = 0;
            $over_time = Carbon::parse('18:00:00');
            $deduction_hour=0;

            $first_enter = $in_punch->first();
            $last_out = $out_punch->last();

            $late_min = 0;

            $delay=0;
            if($first_enter){
                $first_enter = Carbon::parse($first_enter);
                $last_out = Carbon::parse($last_out);
                foreach(array_reverse(DelayCases::cases()) as $case){
                    if($first_enter->greaterThanOrEqualTo(Carbon::parse($case->time()))){
                        $delay =$case->value;
                        break;
                    }
                }
                $early=0;
                foreach(array_reverse(EarlyLeave::cases())as $case){
                    if($last_out->lessThan(Carbon::parse($case->time()))){
                        $early =$case->value;
                        break;
                    }
                }
                $deduction_hour=$delay+$early;
                $total_deduction +=$deduction_hour;

                if($first_enter->greaterThan($work_start) || $last_out->lessThan($work_end)){
                    $late_min = $work_start->diffInMinutes($first_enter) + $last_out->diffInMinutes($work_end);
                }

                if($last_out->greaterThan($over_time)){
                    $over_time_min = (int) Carbon::parse('17:00:00')->diffInMinutes($last_out);
                }

                if($over_time_min>=60){
                    $over_time_min /= 60;
                    $over_time_min = round($over_time_min,0);
                    $total_over_time+= $over_time_min ;
                }
                
                if($late_min<0){
                    $late_min=0;
                }
                
            }

            return (object) [
                's_date' => $date,
                'in' => $in_punch? $in_punch->implode(', '):'-',
                'out' => $out_punch ? $out_punch->implode(', '):'-',
                'delay' => $late_min,
                'over_time' => $over_time_min,
                'deduction_hours' => $deduction_hour
            ];
        })->values();
        
        return [
            'report'          => $report,
            'total_deduction' => $total_deduction,
            'total_over_time' => $total_over_time,
        ];
    }

    public function report_date(Request $request, Employee $employee){

        $data = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // $punsh=xmlFile::where('pin',$employee->pin)->whereBetween('s_date',[$data['start_date'],$data['end_date']])
            //                 ->orderBy('s_date')->orderBy('s_time')->get()->groupBy('s_date');

            // $total_over_time = 0;
            // $total_deduction = 0;
            

            // $report = $punsh->map(function($each_day_punch,$date) use (&$total_deduction, &$total_over_time){

            //     $cleaned_punch = $each_day_punch->map(function($punch){
            //         $time = Carbon::parse($punch->s_time);
            //         $after_noon = Carbon::parse('13:00:00');
            //         $punch->check_type = $time->lessThan($after_noon) ? 'I' : "O" ;
            //         return $punch;
            //     });

            //     $in_punch = $cleaned_punch->where('check_type','I')->pluck('s_time');
            //     $out_punch = $cleaned_punch->where('check_type','O')->pluck('s_time');

            //     $work_start = Carbon::parse('08:00:00');
            //     $work_end = Carbon::parse('17:00:00');
            //     $over_time_min = 0;
            //     $over_time = Carbon::parse('18:00:00');
            //     $deduction_hour=0;

            //     $first_enter = $in_punch->first();
            //     $last_out = $out_punch->last();

            //     $late_min = 0;

            //     $delay=0;
            //     if($first_enter){
            //         $first_enter = Carbon::parse($first_enter);
            //         $last_out = Carbon::parse($last_out);
            //         foreach(array_reverse(DelayCases::cases()) as $case){
            //             if($first_enter->greaterThanOrEqualTo(Carbon::parse($case->time()))){
            //                 $delay =$case->value;
            //                 break;
            //             }
            //         }
            //         $early=0;
            //         foreach(array_reverse(EarlyLeave::cases())as $case){
            //             if($last_out->lessThan(Carbon::parse($case->time()))){
            //                 $early =$case->value;
            //                 break;
            //             }
            //         }
            //         $deduction_hour=$delay+$early;
            //         $total_deduction +=$deduction_hour;

            //         if($first_enter->greaterThan($work_start) || $last_out->lessThan($work_end)){
            //             $late_min = $work_start->diffInMinutes($first_enter) + $last_out->diffInMinutes($work_end);
            //         }

            //         if($last_out->greaterThan($over_time)){
            //             $over_time_min = (int) Carbon::parse('17:00:00')->diffInMinutes($last_out);
            //         }

            //         if($over_time_min>=60){
            //             $over_time_min /= 60;
            //             $over_time_min = round($over_time_min,0);
            //             $total_over_time+= $over_time_min ;
            //         }
                    
            //         if($late_min<0){
            //             $late_min=0;
            //         }
                    
            //     }

            //     return (object) [
            //         's_date' => $date,
            //         'in' => $in_punch? $in_punch->implode(', '):'-',
            //         'out' => $out_punch ? $out_punch->implode(', '):'-',
            //         'delay' => $late_min,
            //         'over_time' => $over_time_min,
            //         'deduction_hours' => $deduction_hour
            //     ];
            // })->values();
        $attendance = $this->buildAttendanceData($employee,$data['start_date'],$data['end_date']);
        $report = $attendance['report'];
        $total_deduction = $attendance['total_deduction'];
        $total_over_time = $attendance['total_over_time'];

        return view('employees.report',compact('employee','report','total_deduction','total_over_time'));
    }


    public function exportPdf(Request $request, Employee $employee) {
        $data = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $punsh=xmlFile::where('pin',$employee->pin)->whereBetween('s_date',[$data['start_date'],$data['end_date']])
                        ->orderBy('s_date')->orderBy('s_time')->get()->groupBy('s_date');

        $report = $punsh->map(function($each_day_punch,$date){

            $cleaned_punch = $each_day_punch->map(function($punch){
                $time = Carbon::parse($punch->s_time);
                $after_noon = Carbon::parse('13:00:00');
                $punch->check_type = $time->lessThan($after_noon) ? 'I' : "O" ;
                return $punch;
            });
            $in_punch = $cleaned_punch->where('check_type','I')->pluck('s_time');
            $out_punch = $cleaned_punch->where('check_type','O')->pluck('s_time');

            $work_start = Carbon::parse('08:00:00');
            $work_end = Carbon::parse('17:00:00');
            $over_time_min=0;
            $over_time = Carbon::parse('18:00:00');

            $first_enter = $in_punch->first();
            $last_out = $out_punch->last();

            $late_min = 0;

            if($first_enter){
                $first_enter = Carbon::parse($first_enter);
                $last_out = Carbon::parse($last_out);
                if($first_enter->greaterThan($work_start) || $last_out->lessThan($work_end)){
                    $late_min = $work_start->diffInMinutes($first_enter) + $last_out->diffInMinutes($work_end);
                }
                if($last_out->greaterThan($over_time)){
                    $over_time_min = (int) Carbon::parse('17:00:00') -> diffInMinutes($last_out);
                }
                if($over_time_min >= 60){
                    $over_time_min /= 60 ;
                    $over_time_min = round($over_time_min,0);
                }
                if($late_min<0){
                    $late_min=0;
                }
            }

            return (object) [
                's_date' => $date,
                'in' => $in_punch? $in_punch->implode(', '):'-',
                'out' => $out_punch ? $out_punch->implode(', '):'-',
                'delay' => $late_min,
                'over_time' => $over_time_min
            ];
        })->values();

        $pdf = Pdf::loadView('employees.employee_report_pdf', [
            'employee'  => $employee,
            'report'    => $report,
            'startDate' => $data['start_date'],
            'endDate'   => $data['end_date'],
        ]);

        return $pdf->stream("attendance-{$employee->pin}.pdf");
    }

    public function exportExcel(Request $request, Employee $employee){

        $data = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $attendance = $this->buildAttendanceData($employee,$data['start_date'],$data['end_date']);

        return Excel::download(
        new ReportExport($attendance['report'], $employee, $data['start_date'], $data['end_date']),
            "attendance-{$employee->pin}.xlsx"
        );

    }

    public function salary_report(Employee $employee, Request $request ){

        $data = $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $attendance = $this->buildAttendanceData($employee, $data['start_date'], $data['end_date']);
        $report = $attendance['report'];
        $total_deduction = $attendance['total_deduction'];
        $total_over_time = $attendance['total_over_time'];
        $start_date = $data['start_date'];
        $end_date = $data['end_date'];

        $total_salary = $employee->salary;
        $daily_salary = $total_salary/30;
        $hour_salary = $daily_salary / 10; 
        $hour_salary = round($hour_salary,2);
        $earnd_over_time = 0 ;
        $total_deduction_amount =  ($hour_salary * $total_deduction) ;

        $report_month = (int) Carbon::parse($start_date)->month;
        $bonusMonth  = session("employee_bonus_month_{$employee->pin}");
        $bouns_percent = (float) ($request->input('bonus_percent',0));
        $is_same_month = ($bonusMonth !== null && (int) $bonusMonth === $report_month);
        $bouns_amount  = $is_same_month ? (float) ($employee->bouns ?? 0) : 0;
        $bouns_percent = $is_same_month ? (float) session("employee_bonus_percent_{$employee->pin}", 0) : 0;

        $bouns_amount = ($bonusMonth !== null && (int) $bonusMonth === $report_month) ? (float) ($employee->bouns ?? 0) : 0;

        if($total_over_time>0){
            $earnd_over_time = $hour_salary *$total_over_time;
        }
        elseif($total_over_time===0){
            $earnd_over_time = 0;
        }

        $total_salary_after_every_thing = round(($total_salary + $earnd_over_time + $bouns_amount )-$total_deduction_amount,2);
        
        return view('employees.salary_report',compact('employee','total_deduction','total_over_time',
                                                'start_date','end_date','hour_salary','earnd_over_time','total_deduction_amount',
                                                'total_salary_after_every_thing','bouns_percent'));
    }

    public function exportSalaryPdf(Request $request, Employee $employee){

        $data = $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $attendance = $this->buildAttendanceData($employee, $data['start_date'], $data['end_date']);
        $total_deduction = $attendance['total_deduction'];
        $total_over_time = $attendance['total_over_time'];
        $start_date = $data['start_date'];
        $end_date   = $data['end_date'];

        $total_salary = (float) $employee->salary;
        $daily_salary = $total_salary / 30;
        $hour_salary  = round($daily_salary / 10, 2);

        $earnd_over_time = $total_over_time > 0 ? round($hour_salary * $total_over_time, 2) : 0;
        $total_deduction_amount = round($hour_salary * $total_deduction, 2);

        $report_month  = (int) Carbon::parse($start_date)->month;
        $bonusMonth    = session("employee_bonus_month_{$employee->pin}");
        $is_same_month = ($bonusMonth !== null && (int) $bonusMonth === $report_month);

        $bouns_amount  = $is_same_month ? (float) ($employee->bouns ?? 0) : 0;
        $bouns_percent = $is_same_month ? (float) session("employee_bonus_percent_{$employee->pin}", 0) : 0;

        $total_salary_after_every_thing = round(
            ($total_salary + $earnd_over_time + $bouns_amount) - $total_deduction_amount,
            2
        );

        $pdf = Pdf::loadView('employees.salary_report_pdf', [
            'employee'  => $employee,
            'startDate'  => $start_date,
            'endDate'   => $end_date,
            'hour_salary'  => $hour_salary,
            'total_deduction'  => $total_deduction,
            'total_over_time'   => $total_over_time,
            'earnd_over_time'   => $earnd_over_time,
            'total_deduction_amount'  => $total_deduction_amount,
            'bouns_percent'  => $bouns_percent,
            'bouns_amount' => $bouns_amount,
            'total_salary_after_every_thing' => $total_salary_after_every_thing,
        ]);

        return $pdf->stream("salary-{$employee->pin}.pdf");
    }

    public function exportSalaryExcel(Request $request,Employee $employee){
        $data = $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $attendance = $this->buildAttendanceData($employee, $data['start_date'], $data['end_date']);

        $total_deduction = $attendance['total_deduction'];
        $total_over_time = $attendance['total_over_time'];
        $start_date = $data['start_date'];
        $end_date   = $data['end_date'];

        $total_salary = (float) $employee->salary;
        $daily_salary = $total_salary / 30;
        $hour_salary  = round($daily_salary / 10, 2);

        $earnd_over_time = $total_over_time > 0 ? round($hour_salary * $total_over_time, 2) : 0;
        $total_deduction_amount = round($hour_salary * $total_deduction, 2);

        $report_month  = (int) Carbon::parse($start_date)->month;
        $bonusMonth    = session("employee_bonus_month_{$employee->pin}");
        $is_same_month = ($bonusMonth !== null && (int) $bonusMonth === $report_month);

        $bouns_amount  = $is_same_month ? (float) ($employee->bouns ?? 0) : 0;
        $bouns_percent = $is_same_month ? (float) session("employee_bonus_percent_{$employee->pin}", 0) : 0;

        $total_salary_after_every_thing = round(
            ($total_salary + $earnd_over_time + $bouns_amount) - $total_deduction_amount,
            2
        );

        return Excel::download(
            new SalaryExport($employee, $data['start_date'], $data['end_date'],[
                'employee'  => $employee,
                'startDate'  => $start_date,
                'endDate'   => $end_date,
                'hour_salary'  => $hour_salary,
                'total_deduction'  => $total_deduction,
                'total_over_time'   => $total_over_time,
                'earnd_over_time'   => $earnd_over_time,
                'total_deduction_amount'  => $total_deduction_amount,
                'bouns_percent'  => $bouns_percent,
                'bouns_amount' => $bouns_amount,
                'total_salary_after_every_thing' => $total_salary_after_every_thing,]
                ),
            "salary-{$employee->pin},{$data['start_date']}--{$data['end_date']}.xlsx"
        );
    }

    public function add_bouns(Employee $employee, Request $request){
        $data = $request->validate([
            'month'         => 'required|integer|min:1|max:12',
            'bonus_percent' => 'required|numeric|min:0|max:100',
        ]);

        $bonusAmount = round(((float) $employee->salary * (float) $data['bonus_percent']) / 100, 2);

        $employee->update([
            'bouns' => $bonusAmount,
        ]);

        session(["employee_bonus_month_{$employee->pin}" => (int) $data['month'],
            "employee_bonus_percent_{$employee->pin}" => (float) $data['bonus_percent'],
        ]);

        return redirect()->back();
    }

    public function add_increment(Employee $employee, Request $request){
        $data = $request->validate([
            'start_date'        => 'required|date',
            'end_date'          => 'required|date|after_or_equal:start_date',
            'increment_percent' => 'required|numeric|min:0|max:100',
        ]);

        $currentSalary = (float) $employee->salary;
        $newSalary = round($currentSalary + (($currentSalary * (float) $data['increment_percent']) / 100), 2);

        $employee->update([
            'salary' => $newSalary,
        ]);

        return redirect()->route('salary_report', [
            'employee'   => $employee->pin,
            'start_date' => $data['start_date'],
            'end_date'   => $data['end_date'],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        //
    }
}
