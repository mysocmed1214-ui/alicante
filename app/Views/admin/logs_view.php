<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .logs-container {
            max-width: 1100px;
            margin: 50px auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            padding: 30px;
        }
        h3 {
            color: #0d6efd;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .table thead {
            background-color: #0d6efd;
            color: white;
        }
        .table tbody tr:hover {
            background-color: #f1f5ff;
        }
        .table td {
            vertical-align: middle;
        }
        .badge-action {
            background-color: #e7f1ff;
            color: #0d6efd;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 30px;
        }
        .back-btn {
            background-color: #6c757d;
            color: white;
            border-radius: 8px;
            transition: 0.3s;
        }
        .back-btn:hover {
            background-color: #5a6268;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="logs-container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3><i class="bi bi-list-check"></i> Activity Logs</h3>
        <a href="<?= base_url('admin/dashboard') ?>" class="btn back-btn">
            <i class="bi bi-arrow-left-circle"></i> Back
        </a>
    </div>

    <p class="text-muted mb-4">Here you can view all recorded system activities, including user logins, updates, and actions.</p>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th><i class="bi bi-person-fill"></i> Username</th>
                    <th><i class="bi bi-activity"></i> Action</th>
                    <th><i class="bi bi-wifi"></i> IP Address</th>
                    <th><i class="bi bi-pc-display"></i> MAC Address</th>
                    <th><i class="bi bi-clock-history"></i> Timestamp</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($logs)): ?>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><strong><?= esc($log['username']) ?></strong></td>
                            <td><span class="badge-action"><?= esc($log['action']) ?></span></td>
                            <td><?= esc($log['ip_address']) ?></td>
                            <td><?= esc($log['mac_address']) ?></td>
                            <td><?= esc($log['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="bi bi-info-circle"></i> No activity logs found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
