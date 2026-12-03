<?php
// Patients
$router->add('GET',  'patients',                'PatientController',     'index');
$router->add('GET',  'patients/create',         'PatientController',     'create');
$router->add('POST', 'patients/create',         'PatientController',     'store');
$router->add('GET',  'patients/{id}',           'PatientController',     'show');
$router->add('GET',  'patients/{id}/edit',      'PatientController',     'edit');
$router->add('POST', 'patients/{id}/edit',      'PatientController',     'update');
$router->add('POST', 'patients/{id}/delete',    'PatientController',     'delete');

// Appointments
$router->add('GET',  'appointments',            'AppointmentController', 'index');
$router->add('GET',  'appointments/create',     'AppointmentController', 'create');
$router->add('POST', 'appointments/create',     'AppointmentController', 'store');
$router->add('GET',  'appointments/{id}',       'AppointmentController', 'show');
$router->add('GET',  'appointments/{id}/edit',  'AppointmentController', 'edit');
$router->add('POST', 'appointments/{id}/edit',  'AppointmentController', 'update');
$router->add('POST', 'appointments/{id}/delete','AppointmentController', 'delete');

// Medical records
$router->add('GET',  'records',                 'RecordController',      'index');
$router->add('GET',  'records/create',          'RecordController',      'create');
$router->add('POST', 'records/create',          'RecordController',      'store');
$router->add('GET',  'records/{id}',            'RecordController',      'show');
$router->add('GET',  'records/{id}/edit',       'RecordController',      'edit');
$router->add('POST', 'records/{id}/edit',       'RecordController',      'update');
$router->add('POST', 'records/{id}/delete',     'RecordController',      'delete');

// Doctors
$router->add('GET',  'doctors',                 'DoctorController',      'index');
$router->add('GET',  'doctors/create',          'DoctorController',      'create');
$router->add('POST', 'doctors/create',          'DoctorController',      'store');
$router->add('GET',  'doctors/{id}',            'DoctorController',      'show');
$router->add('GET',  'doctors/{id}/edit',       'DoctorController',      'edit');
$router->add('POST', 'doctors/{id}/edit',       'DoctorController',      'update');
$router->add('POST', 'doctors/{id}/delete',     'DoctorController',      'delete');

// Reports
$router->add('GET',  'reports',                 'ReportController',      'index');