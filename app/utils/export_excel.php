<?php
// app/utils/export_excel.php

require_once __DIR__ . '/../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

/**
 * Función que genera y descarga un archivo de Excel con estilos y filtros.
 *
 * @param array $data Los datos a exportar.
 */
function exportToExcel(array $data) {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Asistentes');

    // Definir los encabezados del archivo Excel
    $headers = ['Nombres', 'Apellidos', 'Cédula', 'Correo'];
    $sheet->fromArray($headers, null, 'A1');

    // Establecer un ancho de columna automático para una mejor visualización
    foreach (range('A', 'D') as $column) {
        $sheet->getColumnDimension($column)->setAutoSize(true);
    }

    // Aplicar estilos a la fila de encabezados (fila 1)
    $headerStyle = [
        'font' => [
            'bold' => true,
            'color' => ['argb' => 'FFFFFFFF'], // Color de texto blanco
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['argb' => 'FF4C7AD9'], // Color de fondo azul (similar a Bootstrap)
        ],
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['argb' => 'FF000000'],
            ],
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
        ],
    ];

    $sheet->getStyle('A1:D1')->applyFromArray($headerStyle);
    
    // Habilitar el filtro para los encabezados
    $sheet->setAutoFilter('A1:D1');

    // Escribir los datos en las filas del archivo
    $row = 2;
    foreach ($data as $attendee) {
        $sheet->setCellValue('A' . $row, $attendee['nombres']);
        $sheet->setCellValue('B' . $row, $attendee['apellidos']);
        $sheet->setCellValueExplicit('C' . $row, $attendee['cedula'], DataType::TYPE_STRING);
        $sheet->setCellValue('D' . $row, $attendee['correo']);
        $row++;
    }

    // Configurar los encabezados HTTP para la descarga del archivo
    $filename = 'asistentes_' . date('Y-m-d_H-i-s') . '.xlsx';
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    
    // Escribir el archivo y enviarlo al navegador
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
}