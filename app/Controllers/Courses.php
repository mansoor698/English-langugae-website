<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CourseModel;

class Courses extends BaseController
{
    protected $courseModel;

    public function __construct()
    {
        $this->courseModel = new CourseModel();
    }

    /**
     * List all courses
     */
    public function index()
    {
        $data['courses'] = $this->courseModel->findAll();
        return view('courses/index', $data);
    }

    /**
     * Show form to create a new course
     */
    public function create()
    {
        return view('courses/create');
    }

    /**
     * Store a new course in the database
     */
    public function store()
    {
        $this->courseModel->save([
            'title' => $this->request->getPost('title'),
            'slug' => $this->request->getPost('slug'),
            'description' => $this->request->getPost('description'),
            'category' => $this->request->getPost('category'),
            'level' => $this->request->getPost('level'),
            'duration' => $this->request->getPost('duration'),
            'fee' => $this->request->getPost('fee'),
            'start_date' => $this->request->getPost('start_date'),
            'end_date' => $this->request->getPost('end_date'),
            'mode' => $this->request->getPost('mode'),
        ]);

        return redirect()->to('/courses');
    }

    /**
     * Show single course details
     */
    public function show($id)
    {
        $course = $this->courseModel->find($id);

        if (!$course) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Course with ID $id not found");
        }

        return view('courses/show', ['course' => $course]);
    }

    /**
     * Show form to edit a course
     */
    public function edit($id)
    {
        $course = $this->courseModel->find($id);

        if (!$course) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Course with ID $id not found");
        }

        return view('courses/edit', ['course' => $course]);
    }

    /**
     * Update an existing course
     */
    public function update($id)
    {
        $this->courseModel->update($id, [
            'title' => $this->request->getPost('title'),
            'slug' => $this->request->getPost('slug'),
            'description' => $this->request->getPost('description'),
            'category' => $this->request->getPost('category'),
            'level' => $this->request->getPost('level'),
            'duration' => $this->request->getPost('duration'),
            'fee' => $this->request->getPost('fee'),
            'start_date' => $this->request->getPost('start_date'),
            'end_date' => $this->request->getPost('end_date'),
            'mode' => $this->request->getPost('mode'),
        ]);

        return redirect()->to('/courses');
    }

    /**
     * Delete a course
     */
    public function delete($id)
    {
        $this->courseModel->delete($id);
        return redirect()->to('/courses');
    }
}
