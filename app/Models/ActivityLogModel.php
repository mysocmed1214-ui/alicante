<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table = 'activity_logs';
    protected $allowedFields = ['username', 'action', 'ip_address', 'mac_address', 'created_at'];
}
