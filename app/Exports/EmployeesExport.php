<?php

namespace App\Exports;

use App\Employee;
use PHPExcel;
use PHPExcel_Writer_Excel2007;

class EmployeesExport
{
    public function export()
    {
        $employees = Employee::all();

        $excel = new PHPExcel();
        $excel->setActiveSheetIndex(0);

        $sheet = $excel->getActiveSheet();

        // Headers
        $sheet->setCellValue('A1', 'Name');
        $sheet->setCellValue('B1', 'Position');
        $sheet->setCellValue('C1', 'Office');
        $sheet->setCellValue('D1', 'Age');
        $sheet->setCellValue('E1', 'Start Date');
        $sheet->setCellValue('F1', 'Salary');

        $row = 2;

        foreach ($employees as $emp) {
            $sheet->setCellValue('A'.$row, $emp->name);
            $sheet->setCellValue('B'.$row, $emp->position);
            $sheet->setCellValue('C'.$row, $emp->office);
            $sheet->setCellValue('D'.$row, $emp->age);
            $sheet->setCellValue('E'.$row, $emp->start_date);
            $sheet->setCellValue('F'.$row, $emp->salary);
            $row++;
        }

        $writer = new PHPExcel_Writer_Excel2007($excel);
        $fileName = 'employees.xlsx';

        $writer->save($fileName);

        return $fileName;
    }
}
