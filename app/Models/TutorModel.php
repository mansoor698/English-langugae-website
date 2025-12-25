<?php

namespace App\Models;
use CodeIgniter\Model;

class TutorModel extends Model
{
    protected $table = 'tutors';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name','specialty','bio','image_url','created_at','updated_at'];
    protected $useTimestamps = true;
}
