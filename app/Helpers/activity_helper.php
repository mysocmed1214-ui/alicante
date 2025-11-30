<?php

use App\Models\ActivityLogModel;

if (!function_exists('logActivity')) {
    function logActivity($username, $action)
    {
        $request = \Config\Services::request();

        $ip = $request->getIPAddress();

        // Get MAC address (works on local networks; may not on remote servers)
        $mac = 'UNKNOWN';
        $os = strtoupper(PHP_OS_FAMILY);
        if ($os === 'WINDOWS') {
            @exec("getmac", $output);
            if (!empty($output[0])) {
                $mac = strtok($output[0], ' ');
            }
        } elseif ($os === 'LINUX' || $os === 'DARWIN') {
            @exec("ip link | grep link/ether", $output);
            if (!empty($output[0])) {
                preg_match('/..:..:..:..:..:../', $output[0], $matches);
                $mac = $matches[0] ?? 'UNKNOWN';
            }
        }

        $logModel = new ActivityLogModel();
        $logModel->insert([
            'username'   => $username,
            'action'     => $action,
            'ip_address' => $ip,
            'mac_address'=> $mac,
        ]);
    }
}
