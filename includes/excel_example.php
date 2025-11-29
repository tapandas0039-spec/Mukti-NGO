<?php
require_once 'includes/config.php';
require_once 'vendor/autoload.php';     // ← ONLY THIS LINE

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// EXPORT EXAMPLE – Create Excel file
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setCellValue('A1', 'Hello');
$sheet->setCellValue('B1', 'Mukti NGO');

$writer = new Xlsx($spreadsheet);
$filename = "test_export.xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="'. $filename .'"');
$writer->save('php://output');
exit;
?>