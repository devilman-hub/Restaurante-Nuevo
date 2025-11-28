<?php
require_once __DIR__ . '/../modelo/Reporte.php';
require_once __DIR__ . '/../vendor/autoload.php'; // Para Dompdf si PDF

use Dompdf\Dompdf;

class ReporteController {
    private $model;

    public function __construct() {
        $this->model = new Reporte();
    }

    // Mostrar formulario de reporte
    public function index() {
        require __DIR__ . '/../vista/reportes/form.php';
    }

    // Generar reporte en pantalla
    public function generar() {
        $fecha_inicio = $_POST['fecha_inicio'];
        $fecha_fin = $_POST['fecha_fin'];

        $pedidos = $this->model->getPedidosByFecha($fecha_inicio, $fecha_fin);
        require __DIR__ . '/../vista/reportes/list.php';
    }

    // Exportar reporte a CSV
    public function exportCSV() {
        $fecha_inicio = $_POST['fecha_inicio'];
        $fecha_fin = $_POST['fecha_fin'];

        $pedidos = $this->model->getPedidosByFecha($fecha_inicio, $fecha_fin);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=reportes.csv');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Usuario', 'Mesa', 'Total', 'Estado', 'Fecha']);

        foreach ($pedidos as $p) {
            fputcsv($output, [
                $p['id'],
                $p['usuario_nombre'],
                $p['mesa_numero'],
                $p['total'],
                $p['estado'],
                $p['fecha']
            ]);
        }
        fclose($output);
        exit();
    }

    // Exportar reporte a PDF
    public function exportPDF() {
        $fecha_inicio = $_POST['fecha_inicio'];
        $fecha_fin = $_POST['fecha_fin'];

        $pedidos = $this->model->getPedidosByFecha($fecha_inicio, $fecha_fin);

        ob_start();
        include __DIR__ . '/../vista/reportes/pdf_template.php';
        $html = ob_get_clean();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream("reporte_".$fecha_inicio."_a_".$fecha_fin.".pdf", ["Attachment" => true]);
        exit();
    }
}