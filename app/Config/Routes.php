<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route
$routes->get('/', 'LoginController::index');

// ==========================
// 🔐 LOGIN & LOGOUT ROUTES
// ==========================
$routes->get('/login', 'LoginController::index');
$routes->post('/login/auth', 'LoginController::auth');
$routes->get('/logout', 'LoginController::logout');

// ==========================
// 🧑‍💼 ADMIN ROUTES
// ==========================
$routes->get('/admin/login', 'LoginController::adminLogin');
$routes->post('/admin/auth', 'LoginController::adminAuth');
$routes->get('/admin/dashboard', 'Admin::index');

// === Admin Routes ===
$routes->get('admin', 'AdminController::index');
$routes->get('admin/students', 'AdminController::students');
$routes->post('admin/addStudent', 'AdminController::addStudent');
$routes->get('admin/deleteStudent/(:num)', 'AdminController::deleteStudent/$1');
$routes->post('admin/updateStudent/(:num)', 'AdminController::updateStudent/$1');
$routes->get('admin/toggle-system', 'Admin::toggleSystem');



$routes->get('admin/subjects', 'AdminController::subjects');
$routes->post('admin/addSubject', 'AdminController::addSubject');
$routes->get('admin/deleteSubject/(:num)', 'AdminController::deleteSubject/$1');
$routes->post('admin/updateSubject', 'AdminController::updateSubject');


$routes->get('admin/grades', 'AdminController::grades');
$routes->post('admin/addGrade', 'AdminController::addGrade');
$routes->get('admin/deleteGrade/(:num)', 'AdminController::deleteGrade/$1');
$routes->post('admin/updateGrade', 'AdminController::updateGrade');
$routes->get('admin/getStudentGrades/(:num)', 'AdminController::getStudentGrades/$1');
$routes->post('admin/updateGradesForStudent', 'AdminController::updateGradesForStudent');
$routes->get('admin/logs', 'AdminController::logs');



// ==========================
// 🎓 STUDENT ROUTES
// ==========================
$routes->get('maintenance', 'Home::maintenance');
$routes->get('/student/dashboard', 'StudentController::dashboard');
$routes->post('/student/view-grades', 'StudentController::viewGrades');
$routes->get('student', 'StudentController::index');


