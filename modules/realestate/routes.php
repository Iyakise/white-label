<?php
// Properties
$router->add('GET',  'properties',                'PropertyController', 'index');
$router->add('GET',  'properties/create',         'PropertyController', 'create');
$router->add('POST', 'properties/create',         'PropertyController', 'store');
$router->add('GET',  'properties/{id}',           'PropertyController', 'show');
$router->add('GET',  'properties/{id}/edit',      'PropertyController', 'edit');
$router->add('POST', 'properties/{id}/edit',      'PropertyController', 'update');
$router->add('POST', 'properties/{id}/delete',    'PropertyController', 'delete');

// Leads
$router->add('GET',  'leads',                     'LeadController', 'index');
$router->add('GET',  'leads/create',              'LeadController', 'create');
$router->add('POST', 'leads/create',              'LeadController', 'store');
$router->add('GET',  'leads/{id}',                'LeadController', 'show');
$router->add('GET',  'leads/{id}/edit',           'LeadController', 'edit');
$router->add('POST', 'leads/{id}/edit',           'LeadController', 'update');
$router->add('POST', 'leads/{id}/delete',         'LeadController', 'delete');

// Viewings
$router->add('GET',  'viewings',                  'ViewingController', 'index');
$router->add('GET',  'viewings/create',           'ViewingController', 'create');
$router->add('POST', 'viewings/create',           'ViewingController', 'store');
$router->add('GET',  'viewings/{id}',             'ViewingController', 'show');
$router->add('GET',  'viewings/{id}/edit',        'ViewingController', 'edit');
$router->add('POST', 'viewings/{id}/edit',        'ViewingController', 'update');
$router->add('POST', 'viewings/{id}/delete',      'ViewingController', 'delete');

// Agents
$router->add('GET',  'agents',                    'AgentController', 'index');
$router->add('GET',  'agents/create',             'AgentController', 'create');
$router->add('POST', 'agents/create',             'AgentController', 'store');
$router->add('GET',  'agents/{id}',               'AgentController', 'show');
$router->add('GET',  'agents/{id}/edit',          'AgentController', 'edit');
$router->add('POST', 'agents/{id}/edit',          'AgentController', 'update');
$router->add('POST', 'agents/{id}/delete',        'AgentController', 'delete');

// Reports
$router->add('GET',  'reports',                   'ReportController', 'index');

// Enquiries
$router->add('GET',  'enquiries',               'EnquiryController', 'index');
$router->add('POST', 'enquiries/{id}/read',     'EnquiryController', 'markRead');
$router->add('POST', 'enquiries/{id}/delete',   'EnquiryController', 'delete');