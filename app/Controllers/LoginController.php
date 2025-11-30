<?php

namespace App\Controllers;
use App\Models\StudentModel;
use App\Models\SubjectModel;
use App\Models\GradeModel;

class LoginController extends BaseController
{
    public function index()
    {
        helper(['form']);
        return view('login');
    }

    // === MAIN AUTH (Student + Admin) ===
    public function auth()
    {
        $session = session();
        $studentModel = new StudentModel();
        $systemModel = new \App\Models\SystemModel();

        // Check system mode
        $system = $systemModel->first();
        if ($system && $system['system_mode'] === 'maintenance') {
            return redirect()->to('/maintenance')->with('error', 'System is currently under maintenance.');
        }

        // Login request fields
        $studentNumber = $this->request->getPost('student_number');
        $password = $this->request->getPost('password');

        // Find user
        $user = $studentModel->where('student_number', $studentNumber)->first();

        if ($user && (password_verify($password, $user['password']) || $password === $user['password'])) {
            // Save session
            $session->set([
                'student_id' => $user['student_id'],
                'student_number' => $user['student_number'], // needed for StudentController
                'fullname'   => $user['fullname'],
                'course'     => $user['course'],
                'role'       => $user['role'],
                'logged_in'  => true
            ]);

            // Redirect by role
            if ($user['role'] === 'admin') {
                return redirect()->to('/admin');
            }

            return redirect()->to('/student');
        }

        // Failed login
        $session->setFlashdata('error', 'Invalid Student Number or Password');
        return redirect()->to('/login');
    }

    // === ADMIN LOGIN PAGE (UI ONLY) ===
    public function adminLogin()
    {
        helper(['form']);
        return view('admin/login');
    }

    // ADMIN AUTH (HARDCODED)
    public function adminAuth()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Hardcoded admin credentials
        if ($username === 'admin' && $password === 'admin123') {
            session()->set([
                'admin_logged_in' => true,
                'fullname' => 'Admin',
                'role' => 'admin'
            ]);
            return redirect()->to('/admin');
        }

        session()->setFlashdata('error', 'Invalid admin credentials');
        return redirect()->to('/admin/login');
    }

    // LOGOUT
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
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
            'fullname' => $this->request->getPost('fullname'),
            'course' => $this->request->getPost('course'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => $this->request->getPost('role') ?? 'student'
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
            'grade' => $this->request->getPost('grade')
        ]);
        return redirect()->to('/admin/grades');
    }

    public function deleteGrade($id)
    {
        $model = new GradeModel();
        $model->delete($id);
        return redirect()->to('/admin/grades');
    }
}
