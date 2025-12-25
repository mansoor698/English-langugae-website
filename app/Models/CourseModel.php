<?php

namespace App\Models;
use CodeIgniter\Model;

class CourseModel extends Model
{
    protected $table = 'courses'; // Your courses table name
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'description', 'category', 'level', 'duration', 'fee', 'start_date', 'end_date', 'mode'];
}
