<?php
namespace App\Controllers;
use App\Models\StudentModel;
use App\Models\SubjectModel;
use App\Models\GradeModel;

class AdminController extends BaseController
{
    // Dashboard
    public function index()
    {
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
            'fullname' => $this->request->getPost('fullname'),
            'course' => $this->request->getPost('course'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
        ];
        $model->save($data);
         // ✅ Log activity
        $username = session()->get('username') ?? 'admin';
        logActivity($username, 'Added new student: ' . $data['fullname']);
        return redirect()->to('/admin/students');
    }

    public function deleteStudent($id)
    {
        $model = new StudentModel();
        $model->delete($id);
        return redirect()->to('/admin/students');
    }

    public function updateStudent($id)
    {
        $model = new StudentModel();
        $data = [
            'student_number' => $this->request->getPost('student_number'),
            'fullname'       => $this->request->getPost('fullname'),
            'course'         => $this->request->getPost('course'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $model->update($id, $data);
        return redirect()->to(base_url('admin/students'))->with('success', 'Student updated successfully.');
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

    public function updateSubject()
    {
        $subjectModel = new SubjectModel();
        $subjectModel->update($this->request->getPost('subject_id'), [
            'subject_name' => $this->request->getPost('subject_name'),
        ]);
        return redirect()->to('/admin/subjects')->with('success', 'Subject updated successfully.');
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
        $student_id = $this->request->getPost('student_id');
        $grades = $this->request->getPost('grades'); // array: [subject_id => grade]

        if (!$student_id || empty($grades)) {
            return redirect()->back()->with('error', 'Please fill all required fields.');
        }

        foreach ($grades as $subject_id => $gradeValue) {
            if ($gradeValue === '' || $gradeValue === null) continue; // skip empty

            // Check if grade already exists
            $existing = $gradeModel->where('student_id', $student_id)
                                   ->where('subject_id', $subject_id)
                                   ->first();

            if ($existing) {
                $gradeModel->update($existing['grade_id'], ['grade' => $gradeValue]);
            } else {
                $gradeModel->insert([
                    'student_id' => $student_id,
                    'subject_id' => $subject_id,
                    'grade' => $gradeValue
                ]);
            }
        }

        return redirect()->to('/admin/grades')->with('success', 'Grades saved successfully!');
    }

    public function deleteGrade($id)
    {
        $model = new GradeModel();
        $model->delete($id);
        return redirect()->to('/admin/grades');
    }

    public function updateGrade()
    {
        $gradeModel = new GradeModel();
        $gradeModel->update($this->request->getPost('grade_id'), [
            'student_id' => $this->request->getPost('student_id'),
            'subject_id' => $this->request->getPost('subject_id'),
            'grade'      => $this->request->getPost('grade')
        ]);
        return redirect()->to('/admin/grades')->with('success', 'Grade updated successfully.');
    }

    public function getStudentGrades($student_id)
    {
        $db = \Config\Database::connect();
        $subjects = $db->table('subjects')->get()->getResultArray();
        $grades = $db->table('grades')->where('student_id', $student_id)->get()->getResultArray();
        $existingGrades = [];
        foreach ($grades as $g) {
            $existingGrades[$g['subject_id']] = $g['grade'];
        }

        $html = '';
        foreach ($subjects as $sb) {
            $gradeValue = $existingGrades[$sb['subject_id']] ?? '';
            $html .= '
            <div class="d-flex align-items-center mb-2 border rounded p-2">
                <div class="form-check me-3">
                    <input class="form-check-input" type="checkbox" name="subject_ids[]" value="'.$sb['subject_id'].'" '.($gradeValue ? 'checked' : '').'>
                    <label class="form-check-label">'.$sb['subject_name'].'</label>
                </div>
                <input type="text" name="grades['.$sb['subject_id'].']" value="'.$gradeValue.'" class="form-control form-control-sm w-25 ms-auto" placeholder="Enter grade">
            </div>';
        }

        return $html;
    }

    public function updateGradesForStudent()
    {
        $gradeModel = new GradeModel();
        $student_id = $this->request->getPost('student_id');
        $subject_ids = $this->request->getPost('subject_ids');
        $grades = $this->request->getPost('grades');

        if (!$student_id || empty($subject_ids)) {
            return redirect()->back()->with('error', 'Please select at least one subject.');
        }

        foreach ($subject_ids as $subject_id) {
            $gradeValue = $grades[$subject_id] ?? null;
            if (!$gradeValue) continue;

            $existing = $gradeModel->where('student_id', $student_id)
                                   ->where('subject_id', $subject_id)
                                   ->first();

            if ($existing) {
                $gradeModel->update($existing['grade_id'], ['grade' => $gradeValue]);
            } else {
                $gradeModel->insert([
                    'student_id' => $student_id,
                    'subject_id' => $subject_id,
                    'grade' => $gradeValue
                ]);
            }
        }

        return redirect()->to('/admin/grades')->with('success', 'Grades updated successfully!');
    }

    public function logs()
    {
        $logModel = new \App\Models\ActivityLogModel();
        $data['logs'] = $logModel->orderBy('created_at', 'DESC')->findAll();
        return view('admin/logs_view', $data);
    }
}
