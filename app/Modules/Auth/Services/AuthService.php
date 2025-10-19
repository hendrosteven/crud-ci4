<?php
namespace App\Modules\Auth\Services;

use App\Modules\Auth\Models\UserModel;

class AuthService
{
    protected UserModel $userModel;

    public function __construct(UserModel $userModel)
    {
        // $this->userModel = new UserModel();
        $this->userModel = $userModel;
    }

    public function register(string $username, string $email, string $password): bool
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        return $this->userModel->insert([
            'username' => $username,
            'email'    => $email,
            'password' => $hash,
        ]);
    }

    public function attemptLogin(string $email, string $password): bool
    {
        $user = $this->userModel->where('email', $email)->first();

        if (! $user) {
            return false;
        }

        if (! password_verify($password, $user['password'])) {
            return false;
        }

        session()->set('user', $user);
        return true;
    }

    public function logout(): void
    {
        session()->destroy();
    }
}
