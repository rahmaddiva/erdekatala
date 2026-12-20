<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Status rotasi sandi user login → modal peringatan di layout utama.
        // Dihitung sekali di sini agar tersedia di semua halaman ber-layout.
        $session = session();
        if ($session->get('logged_in')) {
            $user = (new \App\Models\UserModel())->find($session->get('id_user'));
            $max  = \App\Libraries\PasswordPolicy::maxAgeDays();
            \Config\Services::renderer()
                ->setData(['pwRotasi' => \App\Libraries\PasswordPolicy::status($user['password_changed_at'] ?? null, $max)], 'raw');
        }
    }
}
