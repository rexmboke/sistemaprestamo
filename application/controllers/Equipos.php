<?php
defined('BASEPATH') OR exit('No direct script access allowed');

<<<<<<< HEAD
class Equipos extends MY_Controller {

    private $id_editando = NULL;
=======
class Equipos extends CI_Controller {
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Equipo_model');
    }

    public function index()
    {
<<<<<<< HEAD
        $filtros = [
            'buscar' => trim((string) $this->input->get('buscar', TRUE)),
            'estado' => (string) $this->input->get('estado', TRUE)
        ];

        $data = [
            'titulo'     => 'Gestión de Equipos',
            'nav_actual' => 'equipos',
            'filtros'    => $filtros,
            'resumen'    => $this->Equipo_model->obtener_resumen(),
            'equipos'    => $this->Equipo_model->obtener_todos($filtros)
        ];

        $this->load->view('layout/header', $data);
        $this->load->view('equipos/index', $data);
        $this->load->view('layout/footer');
=======
        $this->alta();
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd
    }

    public function alta()
    {
<<<<<<< HEAD
        $this->crear();
    }

    public function crear()
    {
        $this->_reglas_validacion(FALSE);

        if ($this->form_validation->run() === FALSE)
        {
            $data = [
                'titulo'     => 'Nuevo Equipo',
                'nav_actual' => 'equipos',
                'modo'       => 'crear',
                'equipo'     => NULL
            ];

            $this->load->view('layout/header', $data);
            $this->load->view('equipos/form', $data);
            $this->load->view('layout/footer');
            return;
        }

        $estado = $this->input->post('estado', TRUE);
        if (!in_array($estado, ['disponible', 'prestado', 'mantenimiento'], TRUE))
        {
            $estado = 'disponible';
        }

        $datos = [
            'codigo_inventario' => strtoupper($this->input->post('codigo_inventario', TRUE)),
            'nombre_equipo'     => $this->input->post('nombre_equipo', TRUE),
            'categoria'         => $this->input->post('categoria', TRUE),
            'estado'            => $estado
        ];

        if ($this->Equipo_model->insertar_equipo($datos))
        {
            $this->session->set_flashdata('exito', 'Equipo registrado correctamente.');
        }
        else
        {
            $this->session->set_flashdata('error', 'No se pudo registrar el equipo en la base de datos.');
        }

        redirect('equipos');
    }

    public function editar($id_equipo = NULL)
    {
        $equipo = $this->Equipo_model->obtener_por_id((int) $id_equipo);
        if (!$equipo)
        {
            $this->session->set_flashdata('error', 'El equipo solicitado no existe.');
            redirect('equipos');
            return;
        }

        $this->id_editando = (int) $id_equipo;
        $this->_reglas_validacion(TRUE);

        if ($this->form_validation->run() === FALSE)
        {
            $data = [
                'titulo'     => 'Editar Equipo',
                'nav_actual' => 'equipos',
                'modo'       => 'editar',
                'equipo'     => $equipo
            ];

            $this->load->view('layout/header', $data);
            $this->load->view('equipos/form', $data);
            $this->load->view('layout/footer');
            return;
        }

        $datos = [
            'codigo_inventario' => strtoupper($this->input->post('codigo_inventario', TRUE)),
            'nombre_equipo'     => $this->input->post('nombre_equipo', TRUE),
            'categoria'         => $this->input->post('categoria', TRUE),
            'estado'            => $this->input->post('estado', TRUE)
        ];

        if ($this->Equipo_model->actualizar_equipo((int) $id_equipo, $datos))
        {
            $this->session->set_flashdata('exito', 'Equipo actualizado correctamente.');
        }
        else
        {
            $this->session->set_flashdata('error', 'No se pudo actualizar el equipo.');
        }

        redirect('equipos');
    }

    public function eliminar($id_equipo = NULL)
    {
        if ($this->input->method() !== 'post')
        {
            redirect('equipos');
            return;
        }

        $equipo = $this->Equipo_model->obtener_por_id((int) $id_equipo);
        if (!$equipo)
        {
            $this->session->set_flashdata('error', 'El equipo seleccionado no existe.');
            redirect('equipos');
            return;
        }

        if ($this->Equipo_model->tiene_prestamos((int) $id_equipo))
        {
            $this->session->set_flashdata(
                'error',
                'No se puede eliminar el equipo "' . $equipo['codigo_inventario'] . '" porque tiene préstamos asociados. Elimina primero sus préstamos o cámbialo a mantenimiento.'
            );
            redirect('equipos');
            return;
        }

        if ($this->Equipo_model->eliminar_equipo((int) $id_equipo))
        {
            $this->session->set_flashdata('exito', 'Equipo eliminado correctamente.');
        }
        else
        {
            $this->session->set_flashdata('error', 'Ocurrió un error al eliminar el equipo.');
        }

        redirect('equipos');
    }

    public function _verificar_codigo_unico($codigo)
    {
        if ($this->Equipo_model->existe_codigo($codigo, $this->id_editando))
        {
            $this->form_validation->set_message('_verificar_codigo_unico', 'Ya existe otro equipo registrado con ese Código de inventario.');
            return FALSE;
        }
        return TRUE;
    }

    private function _reglas_validacion($es_edicion = FALSE)
    {
        $regla_codigo = 'trim|required|max_length[30]|callback__verificar_codigo_unico';

        $this->form_validation->set_rules(
            'codigo_inventario',
            'Código de inventario',
            $regla_codigo,
            [
                'required'   => 'El campo {field} es obligatorio.',
                'max_length' => 'El campo {field} no puede exceder 30 caracteres.'
=======
        $this->form_validation->set_rules(
            'codigo_inventario',
            'Código de inventario',
            'trim|required|max_length[30]|is_unique[equipos.codigo_inventario]',
            [
                'required'   => 'El campo {field} es obligatorio.',
                'max_length' => 'El campo {field} no puede exceder 30 caracteres.',
                'is_unique'  => 'Ya existe un equipo registrado con ese {field}.'
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd
            ]
        );

        $this->form_validation->set_rules(
            'nombre_equipo',
            'Nombre del equipo',
            'trim|required|max_length[100]',
            [
                'required'   => 'El campo {field} es obligatorio.',
                'max_length' => 'El campo {field} no puede exceder 100 caracteres.'
            ]
        );

        $this->form_validation->set_rules(
            'categoria',
            'Categoría',
            'trim|required|max_length[50]',
            [
                'required'   => 'El campo {field} es obligatorio.',
                'max_length' => 'El campo {field} no puede exceder 50 caracteres.'
            ]
        );

<<<<<<< HEAD
        $this->form_validation->set_rules(
            'estado',
            'Estado',
            'trim|required|in_list[disponible,prestado,mantenimiento]',
            [
                'required' => 'El campo {field} es obligatorio.',
                'in_list'  => 'Selecciona un {field} válido.'
            ]
        );
    }
}
=======
        if ($this->form_validation->run() === FALSE)
        {
            $data['equipos'] = $this->Equipo_model->obtener_todos();
            $this->load->view('equipos/alta', $data);
        }
        else
        {
            $datos = [
                'codigo_inventario' => strtoupper($this->input->post('codigo_inventario', TRUE)),
                'nombre_equipo'     => $this->input->post('nombre_equipo', TRUE),
                'categoria'         => $this->input->post('categoria', TRUE),
                'estado'            => 'disponible'
            ];

            if ($this->Equipo_model->insertar_equipo($datos))
            {
                $this->session->set_flashdata('exito', 'Equipo dado de alta correctamente como disponible.');
            }
            else
            {
                $this->session->set_flashdata('error', 'No se pudo registrar el equipo en la base de datos.');
            }

            redirect('equipos/alta');
        }
    }
}
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd
