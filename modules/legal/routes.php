<?php
// Cases
$router->add('GET',  'cases',                   'CaseController',    'index');
$router->add('GET',  'cases/create',            'CaseController',    'create');
$router->add('POST', 'cases/create',            'CaseController',    'store');
$router->add('GET',  'cases/{id}',              'CaseController',    'show');
$router->add('GET',  'cases/{id}/edit',         'CaseController',    'edit');
$router->add('POST', 'cases/{id}/edit',         'CaseController',    'update');
$router->add('POST', 'cases/{id}/delete',       'CaseController',    'delete');

// Clients
$router->add('GET',  'clients',                 'LegalClientController', 'index');
$router->add('GET',  'clients/create',          'LegalClientController', 'create');
$router->add('POST', 'clients/create',          'LegalClientController', 'store');
$router->add('GET',  'clients/{id}',            'LegalClientController', 'show');
$router->add('GET',  'clients/{id}/edit',       'LegalClientController', 'edit');
$router->add('POST', 'clients/{id}/edit',       'LegalClientController', 'update');
$router->add('POST', 'clients/{id}/delete',     'LegalClientController', 'delete');

// Documents
$router->add('GET',  'documents',               'DocumentController', 'index');
$router->add('GET',  'documents/create',        'DocumentController', 'create');
$router->add('POST', 'documents/create',        'DocumentController', 'store');
$router->add('GET',  'documents/{id}',          'DocumentController', 'show');
$router->add('GET',  'documents/{id}/edit',     'DocumentController', 'edit');
$router->add('POST', 'documents/{id}/edit',     'DocumentController', 'update');
$router->add('POST', 'documents/{id}/delete',   'DocumentController', 'delete');

// Billing
$router->add('GET',  'billing',                 'BillingController', 'index');
$router->add('GET',  'billing/create',          'BillingController', 'create');
$router->add('POST', 'billing/create',          'BillingController', 'store');
$router->add('GET',  'billing/{id}',            'BillingController', 'show');
$router->add('GET',  'billing/{id}/edit',       'BillingController', 'edit');
$router->add('POST', 'billing/{id}/edit',       'BillingController', 'update');
$router->add('POST', 'billing/{id}/delete',     'BillingController', 'delete');
$router->add('POST', 'billing/{id}/status',     'BillingController', 'updateStatus');

// Reports
$router->add('GET',  'reports',                 'ReportController',  'index');

// Lawyers
$router->add('GET',  'lawyers',                 'LawyerController', 'index');
$router->add('GET',  'lawyers/create',          'LawyerController', 'create');
$router->add('POST', 'lawyers/create',          'LawyerController', 'store');
$router->add('GET',  'lawyers/{id}',            'LawyerController', 'show');
$router->add('GET',  'lawyers/{id}/edit',       'LawyerController', 'edit');
$router->add('POST', 'lawyers/{id}/edit',       'LawyerController', 'update');
$router->add('POST', 'lawyers/{id}/delete',     'LawyerController', 'delete');