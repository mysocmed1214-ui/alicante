<?php

namespace App\Controllers;

use App\Models\GradeModel;
use App\Models\SystemModel;
use App\Models\ActivityLogModel;

class StudentController extends BaseController
{
    // --- Reusable function for adding logs ---
    private function logActivity($action)
    {
        $session = session();
        $studentName = $session->get('fullname') ?? 'Unknown Student';

        // Get IP address (MAC not available on shared hosting)
        $ipAddress = $this->request->getIPAddress();
        $macAddress = 'N/A'; // exec() is disabled on shared hosting

        $logModel = new ActivityLogModel();
        $logModel->insert([
            'username'    => $studentName,
            'action'      => $action,
            'ip_address'  => $ipAddress,
            'mac_address' => $macAddress,
        ]);
    }

    // --- Main dashboard ---
    public function dashboard()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $systemModel = new SystemModel();
        $system = $systemModel->first();

        $gradeModel = new GradeModel();
        $studentNumber = $session->get('student_number') ?? '';

        $grades = $gradeModel->getStudentGrades($studentNumber);

        // Compute average
        $average = 0;
        if (!empty($grades)) {
            $sum = array_sum(array_column($grades, 'grade'));
            $average = $sum / count($grades);
        }

        // ✅ Log dashboard view
        $this->logActivity('Viewed Dashboard');

        return view('student/grades', [
            'system'   => $system,
            'grades'   => $grades,
            'fullname' => $session->get('fullname'),
            'course'   => $session->get('course'),
            'average'  => number_format($average, 2)
        ]);
    }

    // --- View specific grades page ---
    public function viewGrades()
    {
        $studentNumber = $this->request->getPost('student_number');
        $fullname = $this->request->getPost('fullname');
        $course = $this->request->getPost('course');

        $gradeModel = new GradeModel();
        $grades = $gradeModel->getStudentGrades($studentNumber);

        $average = 0;
        if (!empty($grades)) {
            $sum = array_sum(array_column($grades, 'grade'));
            $average = $sum / count($grades);
        }

        // ✅ Log viewing grades
        $this->logActivity("Viewed Grades for student number {$studentNumber}");

        return view('student/grades', [
            'grades'   => $grades,
            'fullname' => $fullname,
            'course'   => $course,
            'average'  => number_format($average, 2)
        ]);
    }

    // --- Default index page ---
    public function index()
    {
        // ✅ Log page access
        $this->logActivity('Accessed Student Portal');
        return view('student/index');
    }
}
