<?php

namespace App\Controllers;

use App\Models\VentaModel;
use App\Models\DetalleVentaModel;
use App\Models\ClienteModel;
use App\Models\ProductoModel;

class Ventas extends BaseController
{
    public function index()
    {
        $ventaModel = new VentaModel();
        $data['ventas'] = $ventaModel->findAll();

        return view('ventas/index', $data);
    }

    public function crear()
    {
        $clienteModel  = new ClienteModel();
        $productoModel = new ProductoModel();

        $data['clientes']  = $clienteModel->findAll();
        $data['productos'] = $productoModel->findAll();

        return view('ventas/crear', $data);
    }

    public function guardar()
    {
        $ventaModel   = new VentaModel();
        $detalleModel = new DetalleVentaModel();

        // datos del formulario
        $id_cliente = $this->request->getPost('id_cliente');
        $productos  = $this->request->getPost('id_producto'); // array
        $cantidades = $this->request->getPost('cantidad');    // array
        $precios    = $this->request->getPost('precio');      // array

        $total = 0;

        if (is_array($productos)) {
            foreach ($productos as $i => $p) {
                if (!empty($cantidades[$i]) && $cantidades[$i] > 0) {
                    $total += $cantidades[$i] * $precios[$i];
                }
            }
        }

        // guardar cabecera de la venta
        $ventaModel->save([
            'id_cliente' => $id_cliente,
            'id_usuario' => session()->get('id_usuario'),
            'fecha'      => date('Y-m-d H:i:s'),
            'total'      => $total
        ]);

        $id_venta = $ventaModel->insertID();

        // guardar detalle de la venta
        if (is_array($productos)) {
            foreach ($productos as $i => $p) {
                if (!empty($cantidades[$i]) && $cantidades[$i] > 0) {
                    $detalleModel->save([
                        'id_venta'    => $id_venta,
                        'id_producto' => $p,
                        'cantidad'    => $cantidades[$i],
                        'precio'      => $precios[$i],
                        'subtotal'    => $cantidades[$i] * $precios[$i],
                    ]);
                }
            }
        }

        return redirect()->to(base_url('ventas'));
    }
}

