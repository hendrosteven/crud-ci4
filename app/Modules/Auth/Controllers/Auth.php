<?php
namespace App\Modules\Auth\Controllers;

use App\Controllers\BaseController;

// use App\Modules\Auth\Models\UserModel;

class Auth extends BaseController
{
    public function register()
    {
        return view('App\Modules\Auth\Views\register');
    }

    public function storeRegister()
    {
        // $userModel = new UserModel();
        // $userModel->save([
        //     'username' => $this->request->getPost('username'),
        //     'email'    => $this->request->getPost('email'),
        //     'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        // ]);
        $auth = service('auth');
        $auth->register(
            $this->request->getPost('username'),
            $this->request->getPost('email'),
            $this->request->getPost('password')
        );
        return redirect()->to('/login');
    }

    public function login()
    {
        return view('App\Modules\Auth\Views\login');
    }

    public function storeLogin()
    {
        // $userModel = new UserModel();
        // $user      = $userModel->where('email', $this->request->getPost('email'))->first();

        // if ($user && password_verify($this->request->getPost('password'), $user['password'])) {
        //     session()->set('user', $user);
        //     return redirect()->to('/posts');
        // } else {
        //     return redirect()->back()->with('error', 'Invalid credentials');
        // }
        $auth = service('auth');
        if (! $auth->attemptLogin(
            $this->request->getPost('email'),
            $this->request->getPost('password')
        )) {
            return redirect()->back()->with('error', 'Invalid credentials');
        }
        return redirect()->to('/posts');
    }

    public function logout()
    {
        // session()->destroy();
        service('auth')->logout();
        return redirect()->to('/');
    }
}
