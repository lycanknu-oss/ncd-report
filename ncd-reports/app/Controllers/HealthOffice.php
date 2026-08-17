<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class HealthOffice extends BaseController
{
    public function readCsv()
    {
        $filePath = FCPATH . 'dist/health_office2.csv';

        if (!file_exists($filePath)) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'ไม่พบไฟล์ CSV'
            ]);
        }

        $result = [];

        if (($handle = fopen($filePath, 'r')) !== false) {
            // ข้ามบรรทัดแรกที่เป็น Header (ถ้ามี)
            fgetcsv($handle, 1000, ',');

            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                if (isset($row[0]) && isset($row[3])) {
                    $result[] = [
                        'col_a' => trim($row[0]), // ข้อมูลคอลัมน์ A
                        'col_d' => trim($row[3]), // ข้อมูลคอลัมน์ D
                    ];
                }
            }
            fclose($handle);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $result
        ]);
    }
}
