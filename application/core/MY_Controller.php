<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    protected $usuario_actual = [];

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('logueado'))
        {
            $this->session->set_flashdata('error', 'Debes iniciar sesión para acceder al sistema.');
            redirect('auth/login');
            exit;
        }

        $this->usuario_actual = [
            'id_usuario' => (int) $this->session->userdata('id_usuario'),
            'nombre'     => (string) $this->session->userdata('nombre'),
            'usuario'    => (string) $this->session->userdata('usuario'),
            'correo'     => (string) $this->session->userdata('correo'),
            'rol'        => (string) $this->session->userdata('rol')
        ];
    }

    protected function requerir_admin()
    {
        if ($this->usuario_actual['rol'] !== 'admin')
        {
            $this->session->set_flashdata('error', 'No tienes permisos de administrador para acceder a esta sección.');
            redirect('equipos');
            exit;
        }
    }
}
