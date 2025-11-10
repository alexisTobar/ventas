<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/models/Ventas.php';
require_once __DIR__ . '/../app/models/Producto.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

date_default_timezone_set('America/Santiago');
$fecha = $_GET['fecha'] ?? date('Y-m-d');

// Traer ventas con tipo de pago
$ventas = Venta::obtenerPorFecha($fecha);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Ventas $fecha");

// Cabecera
$sheet->setCellValue('A1', '#');
$sheet->setCellValue('B1', 'Producto');
$sheet->setCellValue('C1', 'Cantidad');
$sheet->setCellValue('D1', 'Total');
$sheet->setCellValue('E1', 'Fecha');
$sheet->setCellValue('F1', 'Tipo de Pago'); // nueva columna

// Contenido
$row = 2;
foreach ($ventas as $i => $v) {
    $sheet->setCellValue("A$row", $i + 1);
    $sheet->setCellValue("B$row", $v['nombre']);
    $sheet->setCellValue("C$row", $v['cantidad']);
    $sheet->setCellValue("D$row", $v['total']);
    $sheet->setCellValue("E$row", $v['fecha']);
    $sheet->setCellValue("F$row", $v['tipo_pago']); // agregar tipo de pago
    $row++;
}

// Descargar archivo
$nombreArchivo = "ventas_$fecha.xlsx";
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$nombreArchivo\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
