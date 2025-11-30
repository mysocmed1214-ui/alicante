<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Grades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e8f5e9, #f1f8e9);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            margin: 0;
        }

        /* Navbar */
        .navbar {
            background-color: #2e7d32;
            padding: 0.75rem 2rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            color: #fff !important;
            font-weight: 600;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-brand i {
            font-size: 1.5rem;
        }

        /* Grades Container */
        .grades-container {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            padding: 2.5rem;
            margin-top: 5rem;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            transition: all 0.3s ease;
        }

        .grades-container:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .grades-container h4 {
            color: #2e7d32;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .table th {
            background-color: #66bb6a;
            color: #fff;
        }

        .table-info {
            background-color: #c8e6c9 !important;
        }

        .btn-secondary {
            background-color: #2e7d32;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #1b5e20;
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="bi bi-mortarboard"></i> Student Grades System
            </a>
        </div>
    </nav>

    <!-- Grades Section -->
    <div class="grades-container">
        <div class="text-center mb-4">
            <i class="bi bi-journal-check text-success" style="font-size: 3rem;"></i>
            <h4 class="mt-2"><?= esc($fullname) ?> - <?= esc($course) ?></h4>
            <p class="text-muted">Your official grade record</p>
        </div>

        <table class="table table-bordered text-center align-middle">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($grades as $g): ?>
                <tr>
                    <td><?= esc($g['subject_name']) ?></td>
                    <td><?= esc($g['grade']) ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="table-info fw-bold">
                    <td>General Average</td>
                    <td><?= esc($average) ?></td>
                </tr>
            </tbody>
        </table>

        <div class="text-center mt-4">
            <a href="<?= base_url('student') ?>" class="btn btn-secondary px-4">
                <i class="bi bi-arrow-left-circle"></i> Back to Portal
            </a>
        </div>
    </div>

</body>
</html>
