<?php
// Projects
$router->add('GET',  'projects',                'ProjectController', 'index');
$router->add('GET',  'projects/create',         'ProjectController', 'create');
$router->add('POST', 'projects/create',         'ProjectController', 'store');
$router->add('GET',  'projects/{id}',           'ProjectController', 'show');
$router->add('GET',  'projects/{id}/edit',      'ProjectController', 'edit');
$router->add('POST', 'projects/{id}/edit',      'ProjectController', 'update');
$router->add('POST', 'projects/{id}/delete',    'ProjectController', 'delete');

// Tasks
$router->add('GET',  'tasks',                   'TaskController', 'index');
$router->add('GET',  'tasks/create',            'TaskController', 'create');
$router->add('POST', 'tasks/create',            'TaskController', 'store');
$router->add('GET',  'tasks/{id}',              'TaskController', 'show');
$router->add('GET',  'tasks/{id}/edit',         'TaskController', 'edit');
$router->add('POST', 'tasks/{id}/edit',         'TaskController', 'update');
$router->add('POST', 'tasks/{id}/delete',       'TaskController', 'delete');
$router->add('POST', 'tasks/{id}/status',       'TaskController', 'updateStatus');

// Sites
$router->add('GET',  'sites',                   'SiteController', 'index');
$router->add('GET',  'sites/create',            'SiteController', 'create');
$router->add('POST', 'sites/create',            'SiteController', 'store');
$router->add('GET',  'sites/{id}',              'SiteController', 'show');
$router->add('GET',  'sites/{id}/edit',         'SiteController', 'edit');
$router->add('POST', 'sites/{id}/edit',         'SiteController', 'update');
$router->add('POST', 'sites/{id}/delete',       'SiteController', 'delete');

// Clients
$router->add('GET',  'clients',                 'ClientController', 'index');
$router->add('GET',  'clients/create',          'ClientController', 'create');
$router->add('POST', 'clients/create',          'ClientController', 'store');
$router->add('GET',  'clients/{id}',            'ClientController', 'show');
$router->add('GET',  'clients/{id}/edit',       'ClientController', 'edit');
$router->add('POST', 'clients/{id}/edit',       'ClientController', 'update');
$router->add('POST', 'clients/{id}/delete',     'ClientController', 'delete');

// Reports
$router->add('GET',  'reports',                 'ReportController', 'index');