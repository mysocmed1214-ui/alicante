<?php
namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\SubjectModel;
use App\Models\GradeModel;

class Admin extends BaseController
{
    // Show login page
    public function login()
    {
        return view('admin/login');
    }

    // PROCESS ADMIN LOGIN (HARDCODED)
    public function auth()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Hardcoded credentials
        $adminUsername = 'admin';
        $adminPassword = 'admin123';

        if ($username === $adminUsername && $password === $adminPassword) {
            session()->set([
                'admin_logged_in' => true,
                'admin_name'      => $adminUsername
            ]);
            return redirect()->to(base_url('admin'));
        } else {
            session()->setFlashdata('error', 'Invalid admin credentials');
            return redirect()->to(base_url('admin/login'));
        }
    }

    // Dashboard
    public function index()
    {
        // Only allow access if logged in
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }

        return view('admin/dashboard');
    }

    // === STUDENTS CRUD ===
    public function students()
    {
        $studentModel = new StudentModel();
        $data['students'] = $studentModel->findAll();
        return view('admin/students', $data);
    }

    public function addStudent()
    {
        $model = new StudentModel();
        $data = [
            'student_number' => $this->request->getPost('student_number'),
            'fullname'       => $this->request->getPost('fullname'),
            'course'         => $this->request->getPost('course'),
            'password'       => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'           => $this->request->getPost('role') ?? 'student'
        ];
        $model->save($data);
        return redirect()->to('/admin/students');
    }

    public function deleteStudent($id)
    {
        $model = new StudentModel();
        $model->delete($id);
        return redirect()->to('/admin/students');
    }

    // === SUBJECTS CRUD ===
    public function subjects()
    {
        $model = new SubjectModel();
        $data['subjects'] = $model->findAll();
        return view('admin/subjects', $data);
    }

    public function addSubject()
    {
        $model = new SubjectModel();
        $model->save(['subject_name' => $this->request->getPost('subject_name')]);
        return redirect()->to('/admin/subjects');
    }

    public function deleteSubject($id)
    {
        $model = new SubjectModel();
        $model->delete($id);
        return redirect()->to('/admin/subjects');
    }

    // === GRADES CRUD ===
    public function grades()
    {
        $gradeModel = new GradeModel();
        $studentModel = new StudentModel();
        $subjectModel = new SubjectModel();

        $data['grades'] = $gradeModel
            ->select('grades.*, students.fullname, subjects.subject_name')
            ->join('students', 'students.student_id = grades.student_id')
            ->join('subjects', 'subjects.subject_id = grades.subject_id')
            ->findAll();

        $data['students'] = $studentModel->findAll();
        $data['subjects'] = $subjectModel->findAll();
        return view('admin/grades', $data);
    }

    public function addGrade()
    {
        $gradeModel = new GradeModel();
        $gradeModel->save([
            'student_id' => $this->request->getPost('student_id'),
            'subject_id' => $this->request->getPost('subject_id'),
            'grade'      => $this->request->getPost('grade')
        ]);
        return redirect()->to('/admin/grades');
    }

    public function deleteGrade($id)
    {
        $model = new GradeModel();
        $model->delete($id);
        return redirect()->to('/admin/grades');
    }

    // Toggle system mode
    public function toggleSystem()
    {
        $model = new \App\Models\SystemModel();
        $setting = $model->first();

        $newMode = ($setting['system_mode'] === 'online') ? 'maintenance' : 'online';
        $model->update($setting['id'], ['system_mode' => $newMode]);

        session()->setFlashdata('success', "System is now in <strong>$newMode</strong> mode.");
        return redirect()->to(base_url('admin'));
    }
}
