<?php
namespace App\Modules\Auth\Config;

use App\Modules\Auth\Models\UserModel;
use App\Modules\Auth\Services\AuthService;
use CodeIgniter\Config\BaseService;

class Services extends BaseService
{
    public static function auth($getShared = true): AuthService
    {
        if ($getShared) {
            return static::getSharedInstance('auth');
        }

        // return new AuthService();
        return new AuthService(new UserModel());
    }
}
