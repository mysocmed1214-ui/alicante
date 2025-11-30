<?php

namespace App\Models;
use CodeIgniter\Model;

class GradeModel extends Model
{
    protected $table = 'grades';
    protected $primaryKey = 'grade_id';
    protected $allowedFields = ['student_id', 'subject_id', 'grade'];

    public function getStudentGrades($student_number)
    {
        return $this->db->table('grades g')
            ->select('s.fullname, s.course, sub.subject_name, g.grade')
            ->join('students s', 'g.student_id = s.student_id')
            ->join('subjects sub', 'g.subject_id = sub.subject_id')
            ->where('s.student_number', $student_number)
            ->get()
            ->getResultArray();
    }
}
