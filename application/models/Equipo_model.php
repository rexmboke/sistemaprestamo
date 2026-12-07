<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Equipo_model extends CI_Model {

    public function insertar_equipo($data)
    {
        return $this->db->insert('equipos', $data);
    }

    public function obtener_disponibles()
    {
        $this->db->where('estado', 'disponible');
        $this->db->order_by('nombre_equipo', 'ASC');
        return $this->db->get('equipos')->result_array();
    }

<<<<<<< HEAD
    public function obtener_todos($filtros = [])
    {
        if (!empty($filtros['buscar']))
        {
            $this->db->group_start();
            $this->db->like('codigo_inventario', $filtros['buscar']);
            $this->db->or_like('nombre_equipo', $filtros['buscar']);
            $this->db->or_like('categoria', $filtros['buscar']);
            $this->db->group_end();
        }

        if (!empty($filtros['estado']))
        {
            $this->db->where('estado', $filtros['estado']);
        }

=======
    public function obtener_todos()
    {
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd
        $this->db->order_by('id_equipo', 'DESC');
        return $this->db->get('equipos')->result_array();
    }

    public function obtener_por_id($id_equipo)
    {
<<<<<<< HEAD
        return $this->db->get_where('equipos', ['id_equipo' => (int) $id_equipo])->row_array();
    }

    public function existe_codigo($codigo, $excluir_id = NULL)
    {
        $this->db->where('codigo_inventario', strtoupper($codigo));
        if ($excluir_id !== NULL)
        {
            $this->db->where('id_equipo !=', (int) $excluir_id);
        }
        return $this->db->count_all_results('equipos') > 0;
    }

    public function actualizar_equipo($id_equipo, $data)
    {
        $this->db->where('id_equipo', (int) $id_equipo);
        return $this->db->update('equipos', $data);
=======
        return $this->db->get_where('equipos', ['id_equipo' => $id_equipo])->row_array();
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd
    }

    public function actualizar_estado($id_equipo, $estado)
    {
<<<<<<< HEAD
        $this->db->where('id_equipo', (int) $id_equipo);
        return $this->db->update('equipos', ['estado' => $estado]);
    }

    public function tiene_prestamos($id_equipo)
    {
        $this->db->where('id_equipo', (int) $id_equipo);
        return $this->db->count_all_results('prestamos') > 0;
    }

    public function eliminar_equipo($id_equipo)
    {
        $this->db->where('id_equipo', (int) $id_equipo);
        return $this->db->delete('equipos');
    }

    public function obtener_resumen()
    {
        $resumen = [
            'total'         => 0,
            'disponible'    => 0,
            'prestado'      => 0,
            'mantenimiento' => 0
        ];

        $this->db->select('estado, COUNT(*) AS cantidad');
        $this->db->group_by('estado');
        $filas = $this->db->get('equipos')->result_array();

        foreach ($filas as $fila)
        {
            $estado = $fila['estado'];
            $cantidad = (int) $fila['cantidad'];
            $resumen['total'] += $cantidad;
            if (isset($resumen[$estado]))
            {
                $resumen[$estado] = $cantidad;
            }
        }

        return $resumen;
    }
}
=======
        $this->db->where('id_equipo', $id_equipo);
        return $this->db->update('equipos', ['estado' => $estado]);
    }
}
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd
