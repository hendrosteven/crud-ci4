<?php
namespace Config;

use App\Modules\Auth\Models\UserModel;
use App\Modules\Auth\Services\AuthService;
use CodeIgniter\Config\BaseService;

/**
 * Services Configuration file.
 *
 * Services are simply other classes/libraries that the system uses
 * to do its job. This is used by CodeIgniter to allow the core of the
 * framework to be swapped out easily without affecting the usage within
 * the rest of your application.
 *
 * This file holds any application-specific services, or service overrides
 * that you might need. An example has been included with the general
 * method format you should use for your service methods. For more examples,
 * see the core Services file at system/Config/Services.php.
 */
class Services extends BaseService
{
    public static function auth($getShared = true): AuthService
    {
        if ($getShared) {
            return static::getSharedInstance('auth');
        }

        return new AuthService(new UserMOdel());
    }
}

// --------------------------------------------------------------------
// OPTIONAL: Auto-load module service definitions (if you want HMVC auto-register)
// --------------------------------------------------------------------
$modulesPath = APPPATH . 'Modules/';
$modules     = scandir($modulesPath);

foreach ($modules as $module) {
    if ($module === '.' || $module === '..') {
        continue;
    }

    $servicePath = $modulesPath . $module . '/Config/Services.php';
    if (file_exists($servicePath)) {
        require_once $servicePath;
    }
}
