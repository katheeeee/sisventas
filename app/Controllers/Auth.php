<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function doLogin()
    {
        $usuario = $this->request->getPost('usuario');
        $clave   = $this->request->getPost('clave');

        $usuarioModel = new UsuarioModel();

        // Buscar usuario por nombre de usuario
        $user = $usuarioModel->where('usuario', $usuario)
                             ->where('estado', 1)
                             ->first();

        if (!$user) {
            session()->setFlashdata('error', 'Usuario no encontrado');
            return redirect()->to('/login');
        }

        // Comparar contraseña tal cual (sin hash, como en la BD)
        if ($user['clave'] != $clave) {
            session()->setFlashdata('error', 'Clave incorrecta');
            return redirect()->to('/login');
        }

        // Guardar datos en la sesion
        session()->set('usuario_id', $user['id']);
        session()->set('usuario_nombre', $user['nombre']);
        session()->set('usuario_rol', $user['rol']);

        return redirect()->to('/'); // al inicio del sistema
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
