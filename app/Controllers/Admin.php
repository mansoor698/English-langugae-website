<?php

namespace App\Controllers;

use App\Models\CourseModel;
use App\Models\EnrollmentModel;

class Admin extends BaseController
{
    public function index()
    {
        $session = session();

        // Optional: check role
        if ($session->get('role') != 'admin') {
            return redirect()->to(base_url('login'));
        }

        $courseModel = new CourseModel();
        $enrollModel = new EnrollmentModel();

        $courses = $courseModel->findAll();
        $enrollments = $enrollModel->findAll();

        return view('dashboard/admin', [
            'courses' => $courses,
            'enrollments' => $enrollments,
            'name' => $session->get('name')
        ]);
    }
}
