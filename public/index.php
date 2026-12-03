<?php

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH',  BASE_PATH . '/app');
define('MOD_PATH',  BASE_PATH . '/modules');
define('VIEW_PATH', BASE_PATH . '/views');
define('PUB_PATH',  BASE_PATH . '/public');

require_once APP_PATH . '/config/compat.php';
require_once APP_PATH . '/config/app.php';
require_once APP_PATH . '/config/database.php';
require_once APP_PATH . '/config/session.php';

require_once APP_PATH . '/helpers/functions.php';
require_once APP_PATH . '/helpers/upload.php';
require_once APP_PATH . '/helpers/mail.php';

require_once APP_PATH . '/core/Model.php';
require_once APP_PATH . '/core/View.php';
require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/core/Auth.php';
require_once APP_PATH . '/core/ModuleLoader.php';
require_once APP_PATH . '/core/Router.php';

$moduleLoader = new ModuleLoader();
$moduleLoader->boot();

// ADD THIS LINE TEMPORARILY:
// var_dump(ModuleLoader::getActive(), ModuleLoader::getNav());

$router = new Router();
$router->dispatch();