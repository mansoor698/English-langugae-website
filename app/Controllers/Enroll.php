<?php

namespace App\Controllers;

use App\Models\CourseModel;
use App\Models\EnrollmentModel;

class Enroll extends BaseController
{
    // 🔹 Show Enrollment Form
    public function form($course_id)
    {
        $session = session();

        // Login check
        if (!$session->get('user_id')) {
            return redirect()->to(base_url('login'));
        }

        $courseModel = new CourseModel();
        $course = $courseModel->find($course_id);

        if (!$course) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Course not found');
        }

        return view('enroll/form', [
            'course' => $course
        ]);
    }

    // 🔹 Store Enrollment
    public function store()
    {
        $session = session();

        if (!$session->get('user_id')) {
            return redirect()->to(base_url('login'));
        }

        $enrollModel = new EnrollmentModel();

        $course_id = $this->request->getPost('course_id');

        // Prevent duplicate enroll
        $already = $enrollModel
                    ->where('user_id', $session->get('user_id'))
                    ->where('course_id', $course_id)
                    ->first();

        if ($already) {
            return redirect()->back()->with('error', 'You are already enrolled in this course.');
        }

        $enrollModel->insert([
            'user_id'       => $session->get('user_id'),
            'course_id'     => $course_id,
            'student_name'  => $this->request->getPost('student_name'),
            'student_email' => $this->request->getPost('student_email'),
            'enrolled_at'   => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success', 'Enrollment successful!');
    }
}
