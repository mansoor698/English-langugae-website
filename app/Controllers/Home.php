<?php

namespace App\Controllers;
use App\Models\CourseModel;

class Home extends BaseController
{
    public function index()
    {
        $courseModel = new CourseModel();
        $courses = $courseModel->findAll(); // Get all courses from DB

        return view('home', [
            'courses' => $courses
        ]);
    }
}
