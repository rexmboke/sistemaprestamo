<?php
defined('BASEPATH') OR exit('No direct script access allowed');

<<<<<<< HEAD
class Reportes extends MY_Controller {
=======
class Reportes extends CI_Controller {
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Reporte_model');
    }

    public function index()
    {
        $this->prestamos();
    }

    public function prestamos()
    {
        $filtros = [
            'fecha_inicio' => $this->input->get('fecha_inicio', TRUE) ?: $this->input->post('fecha_inicio', TRUE),
            'fecha_fin'    => $this->input->get('fecha_fin', TRUE) ?: $this->input->post('fecha_fin', TRUE),
            'solicitante'  => trim((string) ($this->input->get('solicitante', TRUE) ?: $this->input->post('solicitante', TRUE))),
            'estatus'      => $this->input->get('estatus', TRUE) ?: $this->input->post('estatus', TRUE)
        ];

        $prestamos = $this->Reporte_model->obtener_prestamos($filtros);

        $devoluciones_tardias = 0;
        foreach ($prestamos as &$fila)
        {
            $es_tardia = ($fila['estatus_prestamo'] === 'retrasado');
            if (!$es_tardia && !empty($fila['fecha_devolucion_real']) && !empty($fila['fecha_devolucion_estimada']))
            {
                $es_tardia = strtotime($fila['fecha_devolucion_real']) > strtotime($fila['fecha_devolucion_estimada']);
            }

            $fila['devolucion_tardia'] = $es_tardia;
            if ($es_tardia)
            {
                $devoluciones_tardias++;
            }
        }
        unset($fila);

        $data = [
<<<<<<< HEAD
            'titulo'               => 'Reporte de Préstamos',
            'nav_actual'           => 'reportes',
=======
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd
            'filtros'              => $filtros,
            'prestamos'            => $prestamos,
            'total_registros'      => count($prestamos),
            'devoluciones_tardias' => $devoluciones_tardias
        ];

<<<<<<< HEAD
        $this->load->view('layout/header', $data);
        $this->load->view('reportes/prestamos', $data);
        $this->load->view('layout/footer');
=======
        $this->load->view('reportes/prestamos', $data);
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd
    }
}
