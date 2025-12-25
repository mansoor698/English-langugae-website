<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default Route
$routes->get('/', 'Home::index');

// --------------------------------------------------
// AUTH ROUTES
// --------------------------------------------------
$routes->get('/register', 'Auth::register');
$routes->post('/register-save', 'Auth::registerSave');

$routes->get('/login', 'Auth::login');
$routes->post('/login-check', 'Auth::loginCheck');

$routes->get('/logout', 'Auth::logout');

// --------------------------------------------------
// DASHBOARD ROUTES
// --------------------------------------------------

// User Dashboard
$routes->get('/dashboard/user', 'Dashboard::user', ['filter' => 'auth']);

// Admin Dashboard
$routes->get('/dashboard/admin', 'Dashboard::admin', ['filter' => 'auth']);

// Admin Course Management
$routes->group('dashboard/admin', ['filter' => 'auth'], function($routes) {
    $routes->get('manage-courses', 'Dashboard::manageCourses');

    // Create Course
    $routes->get('courses/create', 'Dashboard::createCourse');
    $routes->post('courses/store', 'Dashboard::storeCourse');

    // Edit Course
    $routes->get('courses/edit/(:num)', 'Dashboard::editCourse/$1');
    $routes->post('courses/update/(:num)', 'Dashboard::updateCourse/$1');

    // Delete Course
    $routes->get('courses/delete/(:num)', 'Dashboard::deleteCourse/$1');
});

// --------------------------------------------------
// COURSES (Public Pages)
// --------------------------------------------------
$routes->get('/courses', 'Courses::index');
$routes->get('/courses/show/(:num)', 'Courses::show/$1');

// --------------------------------------------------
// ENROLLMENT
// --------------------------------------------------
$routes->get('enroll/(:num)', 'Enroll::form/$1');
$routes->post('enroll/submit', 'Enroll::store');

// --------------------------------------------------
// TUTORS
// --------------------------------------------------
$routes->get('tutors', 'Tutors::index');
$routes->get('tutors/show/(:num)', 'Tutors::show/$1');
