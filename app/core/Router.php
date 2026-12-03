<?php

class Router {

    private array $routes = [];

    public function __construct() {
        $this->registerCoreRoutes();
        $this->registerModuleRoutes();
    }

    private function registerCoreRoutes() {
        // Install routes
        $this->add('GET',  'install',           'InstallController', 'index');
        $this->add('POST', 'install/database',  'InstallController', 'database');
        $this->add('POST', 'install/industry',  'InstallController', 'industry');
        $this->add('POST', 'install/admin',     'InstallController', 'admin');
        $this->add('GET',  'install/complete',  'InstallController', 'complete');
        $this->add('GET',  'install/step2',   'InstallController', 'step2');
        $this->add('GET',  'install/step3',   'InstallController', 'step3');
        $this->add('GET',  'install/reconnect', 'InstallController', 'reconnect');
        $this->add('POST', 'install/reconnect', 'InstallController', 'reconnectSave');
        // $this->add('GET',  'install/step4',   'InstallController', 'step4');

        // Auth routes
        $this->add('GET',  'login',             'AuthController', 'showLogin');
        $this->add('POST', 'login',             'AuthController', 'login');
        $this->add('GET',  'logout',            'AuthController', 'logout');
        $this->add('GET',  'forgot-password',   'AuthController', 'showForgot');
        $this->add('POST', 'forgot-password',   'AuthController', 'forgot');

        // Dashboard
        $this->add('GET',  '',                  'DashboardController', 'index');
        $this->add('GET',  'dashboard',         'DashboardController', 'index');

        // // Users
        // $this->add('GET',  'users',             'UserController', 'index');
        // $this->add('GET',  'users/create',      'UserController', 'create');
        // $this->add('POST', 'users/create',      'UserController', 'store');
        // $this->add('GET',  'users/edit/{id}',   'UserController', 'edit');
        // $this->add('POST', 'users/edit/{id}',   'UserController', 'update');
        // $this->add('POST', 'users/delete/{id}', 'UserController', 'delete');
        // $this->add('GET',  'profile',           'UserController', 'profile');
        // $this->add('POST', 'profile',           'UserController', 'updateProfile');

        // Users
        $this->add('GET',  'users',                  'UserController', 'index');
        $this->add('GET',  'users/create',           'UserController', 'create');
        $this->add('POST', 'users/create',           'UserController', 'store');
        $this->add('GET',  'users/{id}/edit',        'UserController', 'edit');
        $this->add('POST', 'users/{id}/edit',        'UserController', 'update');
        $this->add('POST', 'users/delete/{id}',      'UserController', 'delete');
        $this->add('GET',  'profile',                'UserController', 'profile');
        $this->add('POST', 'profile',                'UserController', 'updateProfile');

        // Settings
        $this->add('GET',  'settings',          'SettingsController', 'index');
        $this->add('POST', 'settings',          'SettingsController', 'update');

        // Files
        $this->add('POST', 'files/upload',        'FileController', 'upload');
        $this->add('GET',  'files/download/{id}', 'FileController', 'download');
        $this->add('POST', 'files/delete/{id}',   'FileController', 'delete');

        // Notifications
        $this->add('GET',  'notifications',               'NotificationController', 'index');
        $this->add('GET',  'notifications/{id}',          'NotificationController', 'read');
        $this->add('GET',  'notifications/mark-all-read', 'NotificationController', 'markAllRead');

        // Audit log
        $this->add('GET', 'audit-log', 'AuditLogController', 'index');

        // Public portal
        $this->add('GET',  'portal',                    'PortalController', 'index');
        $this->add('GET',  'portal/properties',         'PortalController', 'properties');
        $this->add('GET',  'portal/properties/{id}',    'PortalController', 'property');
        $this->add('POST', 'portal/enquiry',            'PortalController', 'enquiry');
        $this->add('GET',  'portal/search',             'PortalController', 'search');

        $this->add('POST', 'settings/test-email', 'SettingsController', 'testEmail');


        // Construction portfolio
        $this->add('GET', 'portfolio',          'PortfolioController', 'index');
        $this->add('GET', 'portfolio/{id}',     'PortfolioController', 'show');
        $this->add('POST','portfolio/enquiry',  'PortfolioController', 'enquiry');


        // Healthcare public booking
        $this->add('GET',  'book',                  'BookingController', 'index');
        $this->add('POST', 'book',                  'BookingController', 'store');
        $this->add('GET',  'book/confirmation/{id}','BookingController', 'confirmation');
        $this->add('GET',  'book/doctors',          'BookingController', 'getDoctors');
        $this->add('GET',  'book/slots',            'BookingController', 'getSlots');


        $this->add('GET',  'reset-password',  'AuthController', 'showReset');
        $this->add('POST', 'reset-password',  'AuthController', 'resetPassword');

        // API routes
    }

    private function registerModuleRoutes() {
        $active = ModuleLoader::getActive();
        if (!$active) return;

        $routesFile = MOD_PATH . '/' . $active . '/routes.php';
        if (file_exists($routesFile)) {
            $router = $this;
            require $routesFile;
        }
    }

    public function add($method, $path, $controller, $action) {
        $this->routes[] = [
            'method'     => strtoupper($method),
            'path'       => trim($path, '/'),
            'controller' => $controller,
            'action'     => $action,
        ];
    }

    public function dispatch() {
        $url = trim($_GET['url'] ?? '', '/');

        // Redirect to install if not installed
        if (!isInstalled()) {
            if (!str_starts_with($url, 'install')) {
                redirect('install');
            }
        } elseif (!canConnectToDatabase()) {
            // installed.php exists, but the DB credentials it points at
            // don't work HERE — almost always caused by uploading a project
            // folder (with its local dev config still inside) to a new
            // server. Instead of letting the app die wherever a controller
            // first calls getDB(), send the admin to a small recovery
            // screen where they can re-enter the live server's real DB
            // credentials without losing their industry/module choice.
            if (!str_starts_with($url, 'install/reconnect')) {
                redirect('install/reconnect');
            }
        }

        $method = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes as $route) {
            $params = $this->match($route, $method, $url);
            if ($params !== false) {
                $this->run($route, $params);
                return;
            }
        }

        $this->notFound();
    }

    private function match($route, $method, $url) {
        if ($route['method'] !== $method) return false;

        $pattern = preg_replace('/\{[a-z]+\}/', '([^/]+)', $route['path']);
        $pattern = '#^' . $pattern . '$#';

        if (preg_match($pattern, $url, $matches)) {
            array_shift($matches);
            return $matches;
        }

        return false;
    }

    private function run($route, $params) {
        $controllerName = $route['controller'];
        $action         = $route['action'];

        // Try module controller first, then core
        $active         = ModuleLoader::getActive();
        $moduleFile     = $active
            ? MOD_PATH . '/' . $active . '/controllers/' . $controllerName . '.php'
            : null;
        $coreFile       = APP_PATH . '/controllers/' . $controllerName . '.php';

        if ($moduleFile && file_exists($moduleFile)) {
            require_once $moduleFile;
        } elseif (file_exists($coreFile)) {
            require_once $coreFile;
        } else {
            $this->notFound();
            return;
        }

        if (!class_exists($controllerName)) {
            die('Controller class not found: ' . $controllerName);
        }

        $controller = new $controllerName();
        if (!method_exists($controller, $action)) {
            die('Action not found: ' . $action . ' in ' . $controllerName);
        }

        call_user_func_array([$controller, $action], $params);
    }

    private function notFound() {
        http_response_code(404);
        if (file_exists(VIEW_PATH . '/errors/404.php')) {
            require VIEW_PATH . '/errors/404.php';
        } else {
            echo '<h1>404 — Page not found</h1>';
        }
    }
}