<?php

namespace App\Controllers;

use App\Models\ProductoModel;

class Productos extends BaseController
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
        $productoModel = new ProductoModel();
        $data['productos'] = $productoModel->findAll();

        return view('productos/index', $data);
    }

    public function crear()
    {
	$this->checkLogin();
        return view('productos/crear');
    }

    public function guardar()
    {
	$this->checkLogin();
        $productoModel = new ProductoModel();

        $productoModel->save([
            'nombre'      => $this->request->getPost('nombre'),
            'categoria'   => $this->request->getPost('categoria'),
            'talla'       => $this->request->getPost('talla'),
            'color'       => $this->request->getPost('color'),
            'descripcion' => $this->request->getPost('descripcion'),
            'precio'      => $this->request->getPost('precio'),
            'stock'       => $this->request->getPost('stock'),
            'estado'      => 1
        ]);

        session()->setFlashdata('msg', 'Producto registrado correctamente');
        return redirect()->to('/productos');
    }

    public function editar($id)
    {
	$this->checkLogin();
        $productoModel = new ProductoModel();
        $data['producto'] = $productoModel->find($id);

        return view('productos/editar', $data);
    }

    public function actualizar()
    {
	$this->checkLogin();
        $productoModel = new ProductoModel();

        $id = $this->request->getPost('id');

        $productoModel->update($id, [
            'nombre'      => $this->request->getPost('nombre'),
            'categoria'   => $this->request->getPost('categoria'),
            'talla'       => $this->request->getPost('talla'),
            'color'       => $this->request->getPost('color'),
            'descripcion' => $this->request->getPost('descripcion'),
            'precio'      => $this->request->getPost('precio'),
            'stock'       => $this->request->getPost('stock')
        ]);

        session()->setFlashdata('msg', 'Producto actualizado correctamente');
        return redirect()->to('/productos');
    }

    public function eliminar($id)
    {
	$this->checkLogin();
        $productoModel = new ProductoModel();
        $productoModel->delete($id);

        session()->setFlashdata('msg', 'Producto eliminado');
        return redirect()->to('/productos');
    }
}

