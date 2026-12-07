<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prestamo_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Equipo_model');
    }

    public function obtener_equipos_disponibles()
    {
        $this->db->where('estado', 'disponible');
        $this->db->order_by('nombre_equipo', 'ASC');
        return $this->db->get('equipos')->result_array();
    }

<<<<<<< HEAD
    public function obtener_equipos_para_edicion($id_equipo_actual)
    {
        $this->db->group_start();
        $this->db->where('estado', 'disponible');
        $this->db->or_where('id_equipo', (int) $id_equipo_actual);
        $this->db->group_end();
        $this->db->order_by('nombre_equipo', 'ASC');
        return $this->db->get('equipos')->result_array();
    }

    public function obtener_todos($filtros = [])
    {
        $this->db->select('p.*, e.codigo_inventario, e.nombre_equipo, e.categoria, e.estado AS estado_equipo');
        $this->db->from('prestamos p');
        $this->db->join('equipos e', 'e.id_equipo = p.id_equipo');

        if (!empty($filtros['buscar']))
        {
            $this->db->group_start();
            $this->db->like('p.nombre_solicitante', $filtros['buscar']);
            $this->db->or_like('p.no_control', $filtros['buscar']);
            $this->db->or_like('e.codigo_inventario', $filtros['buscar']);
            $this->db->or_like('e.nombre_equipo', $filtros['buscar']);
            $this->db->group_end();
        }

        if (!empty($filtros['estatus']))
        {
            $this->db->where('p.estatus_prestamo', $filtros['estatus']);
        }

        $this->db->order_by('p.id_prestamo', 'DESC');
        return $this->db->get()->result_array();
    }

=======
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd
    public function registrar_prestamo($data)
    {
        $this->db->trans_start();

        $prestamo_data = [
            'id_equipo'                 => (int) $data['id_equipo'],
            'no_control'                => $data['no_control'],
            'nombre_solicitante'        => $data['nombre_solicitante'],
            'fecha_prestamo'            => $data['fecha_prestamo'],
            'fecha_devolucion_estimada' => $data['fecha_devolucion_estimada'],
            'fecha_devolucion_real'     => NULL,
            'estatus_prestamo'          => 'activo'
        ];

        $this->db->insert('prestamos', $prestamo_data);
        $this->Equipo_model->actualizar_estado((int) $data['id_equipo'], 'prestado');

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

<<<<<<< HEAD
    public function actualizar_prestamo($id_prestamo, $data)
    {
        $actual = $this->obtener_prestamo_por_id($id_prestamo);
        if (!$actual)
        {
            return FALSE;
        }

        $this->db->trans_start();

        $id_equipo_anterior = (int) $actual['id_equipo'];
        $id_equipo_nuevo = (int) $data['id_equipo'];
        $estatus_anterior = $actual['estatus_prestamo'];
        $estatus_nuevo = $data['estatus_prestamo'];

        $this->db->where('id_prestamo', (int) $id_prestamo);
        $this->db->update('prestamos', [
            'id_equipo'                 => $id_equipo_nuevo,
            'no_control'                => $data['no_control'],
            'nombre_solicitante'        => $data['nombre_solicitante'],
            'fecha_prestamo'            => $data['fecha_prestamo'],
            'fecha_devolucion_estimada' => $data['fecha_devolucion_estimada'],
            'fecha_devolucion_real'     => $data['fecha_devolucion_real'],
            'estatus_prestamo'          => $estatus_nuevo
        ]);

        // Sincronizar estado de equipos si cambió equipo o estatus
        if ($id_equipo_anterior !== $id_equipo_nuevo && $estatus_anterior === 'activo')
        {
            $this->Equipo_model->actualizar_estado($id_equipo_anterior, 'disponible');
        }

        if ($estatus_nuevo === 'activo')
        {
            $this->Equipo_model->actualizar_estado($id_equipo_nuevo, 'prestado');
        }
        elseif ($estatus_anterior === 'activo' && $estatus_nuevo !== 'activo')
        {
            $this->Equipo_model->actualizar_estado($id_equipo_nuevo, 'disponible');
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function eliminar_prestamo($id_prestamo)
    {
        $actual = $this->obtener_prestamo_por_id($id_prestamo);
        if (!$actual)
        {
            return FALSE;
        }

        $this->db->trans_start();

        $this->db->where('id_prestamo', (int) $id_prestamo);
        $this->db->delete('prestamos');

        if ($actual['estatus_prestamo'] === 'activo')
        {
            $this->Equipo_model->actualizar_estado((int) $actual['id_equipo'], 'disponible');
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

=======
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd
    public function obtener_prestamos_activos()
    {
        $this->db->select('p.*, e.codigo_inventario, e.nombre_equipo, e.categoria, e.estado AS estado_equipo');
        $this->db->from('prestamos p');
        $this->db->join('equipos e', 'e.id_equipo = p.id_equipo');
        $this->db->where('p.estatus_prestamo', 'activo');
        $this->db->order_by('p.fecha_prestamo', 'DESC');
        return $this->db->get()->result_array();
    }

    public function obtener_prestamo_por_id($id_prestamo)
    {
        $this->db->select('p.*, e.codigo_inventario, e.nombre_equipo, e.categoria');
        $this->db->from('prestamos p');
        $this->db->join('equipos e', 'e.id_equipo = p.id_equipo');
        $this->db->where('p.id_prestamo', (int) $id_prestamo);
        return $this->db->get()->row_array();
    }

    public function procesar_devolucion($id_prestamo, $reporta_falla = FALSE)
    {
        $prestamo = $this->obtener_prestamo_por_id($id_prestamo);
        if (!$prestamo || $prestamo['estatus_prestamo'] !== 'activo')
        {
            return FALSE;
        }

        $fecha_real = date('Y-m-d H:i:s');
        $hubo_retraso = strtotime($fecha_real) > strtotime($prestamo['fecha_devolucion_estimada']);
        $nuevo_estatus = $hubo_retraso ? 'retrasado' : 'devuelto';
        $nuevo_estado_equipo = $reporta_falla ? 'mantenimiento' : 'disponible';

        $this->db->trans_start();

        $this->db->where('id_prestamo', (int) $id_prestamo);
        $this->db->update('prestamos', [
            'fecha_devolucion_real' => $fecha_real,
            'estatus_prestamo'      => $nuevo_estatus
        ]);

        $this->db->where('id_equipo', (int) $prestamo['id_equipo']);
        $this->db->update('equipos', [
            'estado' => $nuevo_estado_equipo
        ]);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE)
        {
            return FALSE;
        }

        return [
            'estatus_prestamo'      => $nuevo_estatus,
            'estado_equipo'         => $nuevo_estado_equipo,
            'fecha_devolucion_real' => $fecha_real
        ];
    }
}
