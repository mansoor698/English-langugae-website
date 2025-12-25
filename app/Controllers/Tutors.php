<?php

namespace App\Controllers;
use App\Models\TutorModel;

class Tutors extends BaseController
{
    public function index()
    {
        $tutorModel = new TutorModel();
        $data['tutors'] = $tutorModel->findAll(); // fetch all tutors
        return view('tutors/index', $data);
    }

    public function show($id)
    {
        $tutorModel = new TutorModel();
        $data['tutor'] = $tutorModel->find($id);
        if(!$data['tutor']){
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Tutor not found");
        }
        return view('tutors/show', $data);
    }
}
