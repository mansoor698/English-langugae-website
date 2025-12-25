<?php

namespace App\Controllers;

use App\Models\CourseModel;
use App\Models\UserModel;
use App\Models\EnrollmentModel;

class Dashboard extends BaseController
{
    protected $courseModel;
    protected $userModel;
    protected $enrollmentModel;

    public function __construct()
    {
        $this->courseModel = new CourseModel();
        $this->userModel = new UserModel();
        $this->enrollmentModel = new EnrollmentModel();
    }

    // ---------------------------
    // Admin Dashboard
    // ---------------------------
    public function admin()
    {
        $data = [
            'totalCourses' => $this->courseModel->countAll(),
            'totalUsers' => $this->userModel->countAll(),
            'totalEnrollments' => $this->enrollmentModel->countAll(),
            'users' => $this->userModel->findAll(),
            'enrollments' => $this->enrollmentModel
        ];

        return view('dashboard/admin', $data);
    }

    // ---------------------------
    // User Dashboard
    // ---------------------------
    public function user()
    {
        $data = [
            'enrolledCourses' => $this->enrollmentModel
                ->where('user_id', session()->get('user_id'))
                ->join('courses', 'courses.id = enrollments.course_id')
                ->findAll()
        ];

        return view('dashboard/user', $data);
    }

    // ---------------------------
    // Manage Courses
    // ---------------------------
    public function manageCourses()
    {
        $data = [
            'courses' => $this->courseModel->findAll()
        ];

        return view('dashboard/manage_courses', $data);
    }

    // ---------------------------
    // Create Course Form
    // ---------------------------
    public function createCourse()
    {
        return view('dashboard/create_course');
    }

    // ---------------------------
    // Store New Course
    // ---------------------------
    public function storeCourse()
    {
        $this->courseModel->insert([
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'category' => $this->request->getPost('category'),
            'level' => $this->request->getPost('level'),
            'duration' => $this->request->getPost('duration'),
            'fee' => $this->request->getPost('fee'),
            'start_date' => $this->request->getPost('start_date'),
            'end_date' => $this->request->getPost('end_date'),
            'mode' => $this->request->getPost('mode')
        ]);

        return redirect()->to('/dashboard/admin/manage-courses')->with('success', 'Course created successfully');
    }

    // ---------------------------
    // Edit Course Form
    // ---------------------------
    public function editCourse($id = null)
    {
        $course = $this->courseModel->find($id);

        if (!$course) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Course not found.');
        }

        return view('dashboard/edit_course', ['course' => $course]);
    }

    // ---------------------------
    // Update Course
    // ---------------------------
    public function updateCourse($id = null)
    {
        $this->courseModel->update($id, [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'category' => $this->request->getPost('category'),
            'level' => $this->request->getPost('level'),
            'duration' => $this->request->getPost('duration'),
            'fee' => $this->request->getPost('fee'),
            'start_date' => $this->request->getPost('start_date'),
            'end_date' => $this->request->getPost('end_date'),
            'mode' => $this->request->getPost('mode')
        ]);

        return redirect()->to('/dashboard/admin/manage-courses')->with('success', 'Course updated successfully');
    }

    // ---------------------------
    // Delete Course
    // ---------------------------
    public function deleteCourse($id = null)
    {
        $this->courseModel->delete($id);
        return redirect()->to('/dashboard/admin/manage-courses')->with('success', 'Course deleted successfully');
    }

} // End of Dashboard class
