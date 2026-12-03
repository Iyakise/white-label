<?php

class Controller {

    protected function view($template, $data = []) {
        $data['_module']   = ModuleLoader::getConfig();
        $data['_nav']      = ModuleLoader::getNav();
        $data['_user']     = Auth::user();
        $data['_appName']  = APP_NAME;

        extract($data);

        // Check module view first, then fall back to core view
        $active       = ModuleLoader::getActive();
        $moduleView   = $active
            ? MOD_PATH . '/' . $active . '/views/' . $template . '.php'
            : null;
        $coreView     = VIEW_PATH . '/' . $template . '.php';

        if ($moduleView && file_exists($moduleView)) {
            require $moduleView;
        } elseif (file_exists($coreView)) {
            require $coreView;
        } else {
            die('View not found: ' . $template);
        }
    }

    protected function redirect($path) {
        redirect($path);
    }

    protected function requireAuth() {
        Auth::require();
    }

    protected function requireAdmin() {
        Auth::requireAdmin();
    }

    protected function json($data, $code = 200) {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function input($key, $default = null) {
        return sanitize($_POST[$key] ?? $_GET[$key] ?? $default);
    }

    protected function post($key, $default = null) {
        return sanitize($_POST[$key] ?? $default);
    }

    protected function get($key, $default = null) {
        return sanitize($_GET[$key] ?? $default);
    }

    protected function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
}