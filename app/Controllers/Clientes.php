<?php

namespace App\Controllers;

use App\Models\ClienteModel;

class Clientes extends BaseController
{
	private function checkLogin()
{
    if (!session()->get('usuario_id')) {
        return redirect()->to('/login')->send();
    }
}

    public function index()
    {
	 $this->checkLogin();
        $clienteModel = new ClienteModel();
        $data['clientes'] = $clienteModel->findAll();

        return view('clientes/index', $data);
    }

    public function crear()
    {
	 $this->checkLogin();
        return view('clientes/crear');
    }

    public function guardar()
    {
	 $this->checkLogin();
        $clienteModel = new ClienteModel();

        $clienteModel->save([
            'nombres'   => $this->request->getPost('nombres'),
            'apellidos' => $this->request->getPost('apellidos'),
            'documento' => $this->request->getPost('documento'),
            'direccion' => $this->request->getPost('direccion'),
            'telefono'  => $this->request->getPost('telefono'),
            'correo'    => $this->request->getPost('correo')
        ]);

        session()->setFlashdata('msg', 'Cliente registrado correctamente');
        return redirect()->to('/clientes');
    }

    public function editar($id)
    {
	 $this->checkLogin();
        $clienteModel = new ClienteModel();
        $data['cliente'] = $clienteModel->find($id);

        return view('clientes/editar', $data);
    }

    public function actualizar()
    {
	 $this->checkLogin();
        $clienteModel = new ClienteModel();
        $id = $this->request->getPost('id');

        $clienteModel->update($id, [
            'nombres'   => $this->request->getPost('nombres'),
            'apellidos' => $this->request->getPost('apellidos'),
            'documento' => $this->request->getPost('documento'),
            'direccion' => $this->request->getPost('direccion'),
            'telefono'  => $this->request->getPost('telefono'),
            'correo'    => $this->request->getPost('correo')
        ]);

        session()->setFlashdata('msg', 'Cliente actualizado correctamente');
        return redirect()->to('/clientes');
    }

    public function eliminar($id)
    {
	 $this->checkLogin();
        $clienteModel = new ClienteModel();
        $clienteModel->delete($id);

        session()->setFlashdata('msg', 'Cliente eliminado');
        return redirect()->to('/clientes');
    }
}
