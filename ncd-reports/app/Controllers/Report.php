<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Report extends BaseController
{
    private function dateThai($strDate)
    {
        if (!$strDate) return "";
        $strYear = date("Y", strtotime($strDate)) + 543;
        $strMonth = date("n", strtotime($strDate));
        $strDay = date("j", strtotime($strDate));
        $strMonthCut = ["", "มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน", "พฤษภาคม", "มิถุนายน", "กรกฏาคม", "สิงหาคม", "กันยายน", "ตุลาคม", "พฤศจิกายน", "ธันวาคม"];
        return "$strDay " . $strMonthCut[$strMonth] . " $strYear";
    }

    private function dateShortThai($strDate)
    {
        if (!$strDate) return "";
        $strYear = date("Y", strtotime($strDate)) + 543;
        $strMonth = date("n", strtotime($strDate));
        $strDay = date("j", strtotime($strDate));
        $strMonthCut = ["", "ม.ค.", "ก.พ.", "มี.ค.", "เม.ย.", "พ.ค.", "มิ.ย.", "ก.ค.", "ส.ค.", "ก.ย.", "ต.ค.", "พ.ย.", "ธ.ค."];
        return "$strDay " . $strMonthCut[$strMonth] . " $strYear";
    }

    // ฟังก์ชันแปลงวันที่ DD/MM/YYYY -> YYYY-MM-DD สำหรับ MySQL
    private function formatDateToYmd($dateStr)
    {
        if (!$dateStr) return date('Y-m-d');
        if (strpos($dateStr, '/') !== false) {
            $parts = explode('/', $dateStr);
            if (count($parts) === 3) {
                // $parts[0] = DD, $parts[1] = MM, $parts[2] = YYYY
                return "{$parts[2]}-{$parts[1]}-{$parts[0]}";
            }
        }
        return $dateStr;
    }

    public function call_database($hospcode = null, $dstart = null, $dend = null)
    {
        // ... รับค่า POST ...
        $dstartRaw = $this->request->getPost('dstart') ?: $dstart;
        $dendRaw   = $this->request->getPost('dend') ?: ($dend ?: $dstartRaw);

        // แปลงเป็น YYYY-MM-DD ก่อนใช้ใน SQL
        $dstart = $this->formatDateToYmd($dstartRaw);
        $dend   = $this->formatDateToYmd($dendRaw);

        $hospcode = $this->request->getPost('hospcode') ?: $hospcode;

        if (!$hospcode) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'กรุณาระบุรหัสหน่วยบริการ (Hospcode)']);
        }

        // =========================================================================
        // 🛠️ ปรับเปลี่ยนชื่อ Database ตามโครงสร้างของระบบคุณตรงนี้
        // =========================================================================
        // ตัวอย่างที่ 1: เติม prefix/suffix ให้รหัสหน่วยบริการ เช่น jhcis_01234 หรือ 01234_jhcisdb
       // $dbname = $hospcode ? 'jhcisdb' : null;

        // ตัวอย่างที่ 2: หากต้องการใช้ชื่อ Database คงที่ หรือเปลี่ยนรูปแบบอื่น สามารถแก้ไขตัวแปร $dbname ได้ที่นี่
        $dbname = $hospcode . '_jhcisdb';
        // =========================================================================

        // การตั้งค่า Database แบบ Dynamic
        $custom = [
            'DSN'      => '',
            'hostname' => 'localhost',
            'username' => 'root',
            'password' => '123456',
            'database' => $dbname,
            'DBDriver' => 'MySQLi',
            'port'     => 3333,
            'DBDebug'  => true,
            'charset'  => 'utf8mb4',
            'DBCollat' => 'utf8mb4_general_ci',
        ];

        try {
            $db = \Config\Database::connect($custom);
        } catch (\Throwable $th) {
            return $this->response->setStatusCode(500)->setJSON([
                'error' => "ไม่สามารถเชื่อมต่อฐานข้อมูล {$dbname} ได้: " . $th->getMessage()
            ]);
        }

        // --- SQL Query 1 ---
        $sql_querySheet1 = "SELECT s.pcucode, h.hosname, p.pid, p.prename, p.fname, p.lname, p.birth,
                            IF(p.sex = 1, 'ชาย', 'หญิง') As gender, p.age, DATE_FORMAT(s.visitdate, '%d/%m/%Y') AS d_service,
                            s.visitno AS seq, dr.fullname, dr.dr_username, dr.doctor1, dr.officerposition,
                            GROUP_CONCAT(DISTINCT s.symptoms) AS symt,
                            GROUP_CONCAT(DISTINCT di.diagcode) AS diag,   
                            GROUP_CONCAT(DISTINCT dr.drugcode) AS d_code,
                            GROUP_CONCAT(dr.drugname) AS d_name,
                            GROUP_CONCAT(dr.unit) AS unit,
                            GROUP_CONCAT(dr.costprice) AS c_price,
                            GROUP_CONCAT(dr.realprice) AS r_price,
                            GROUP_CONCAT(dr.unit * dr.costprice) AS sc_price,
                            GROUP_CONCAT(dr.unit * dr.realprice) AS sr_price
                            FROM visit s
                            LEFT JOIN (
                                SELECT drx.visitno, drx.drugcode, cd.drugname, drx.unit, drx.realprice, drx.costprice, drx.doctor1, ur.fullname, ur.username AS dr_username, ur.officerposition
                                FROM visitdrug drx
                                LEFT JOIN cdrug cd ON cd.drugcode = drx.drugcode  
                                LEFT JOIN `user` ur ON ur.username = drx.doctor1
                            ) dr ON dr.visitno = s.visitno
                            LEFT JOIN visitdiag di ON di.visitno = s.visitno
                            LEFT JOIN (
                                SELECT px.*, TIMESTAMPDIFF(YEAR, px.birth, ?) AS age 
                                FROM person px
                            ) p ON p.pid = s.pid
                            LEFT JOIN chospital h ON h.hoscode = s.pcucode
                            WHERE di.diagcode IS NOT NULL 
                            AND dr.drugcode IS NOT NULL 
                            AND (s.visitdate BETWEEN ? AND ?)
                            GROUP BY s.visitno
                            ORDER BY s.visitno ASC";

        // --- SQL Query 2 ---
        $sql_querySheet2 = "SELECT s.pcucode HOSPCODE, h.hosname HOSPNAME, s.visitno SEQ, g.drugcode DRUGCODE, 
                            g.drugcode24 DRUGCODE24, g.drugname DRUGNAME, DATE_FORMAT(s.visitdate, '%d/%m/%Y') D_SERVICE,
                            SUM(g.unit) UNIT, SUM(DISTINCT g.costprice) COST, SUM(DISTINCT g.realprice) REALCOST,
                            GROUP_CONCAT(DISTINCT g.fullname) DOCTOR, DATE_FORMAT(NOW(), '%Y-%m-%d') AS 'UPDATE' 
                            FROM visit s
                            LEFT JOIN chospital h ON h.hoscode = s.pcucode
                            LEFT JOIN (
                                SELECT a.visitno, a.pcucode, a.drugcode, b.drugcode24, b.drugname, a.unit, a.costprice, a.realprice, dr.fullname 
                                FROM visitdrug a
                                LEFT JOIN cdrug b ON a.drugcode = b.drugcode
                                LEFT JOIN (
                                    SELECT CONCAT(pr.prename, u.fname, ' ', u.lname) fullname, u.username 
                                    FROM USER u
                                    LEFT JOIN _tmpprename_code pr ON pr.prenamecode = u.prename 
                                ) dr ON dr.username = a.doctor1 
                            ) g ON g.pcucode = s.pcucode AND g.visitno = s.visitno 
                            WHERE g.drugcode IS NOT NULL AND (s.visitdate BETWEEN ? AND ?)
                            GROUP BY g.drugcode 
                            ORDER BY s.visitdate ASC";

        $query  = $db->query($sql_querySheet1, [$dend, $dstart, $dend]);
        $query2 = $db->query($sql_querySheet2, [$dstart, $dend]);

        // --- Excel Generator & Styling ---
        $spreadsheet = new Spreadsheet();
        
        // กำหนด Font เริ่มต้น
        $spreadsheet->getDefaultStyle()->getFont()->setName('TH SarabunPSK');
        $spreadsheet->getDefaultStyle()->getFont()->setSize(14);

        $styleHeader = [
            'font'      => ['bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF23E700']],
        ];

        $styleData = [
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            'alignment' => ['vertical' => Alignment::VERTICAL_TOP, 'wrapText' => true],
        ];

        // --- Sheet 1 ---
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle("รายงานทะเบียน_NCD");

        $headers1 = ['ลำดับ', 'Hoscode', 'หน่วยบริการ', 'วันให้บริการ', 'PID', 'คำนำหน้า', 'ชื่อ', 'นามสกุล', 'ว/ด/ป เกิด', 'อายุ', 'SEQ', 'อาการสำคัญ', 'Dx', 'Drugcode', 'Drugname', 'จำนวน(1)', 'ราคาต่อหน่วย(2)', 'ราคาต้นทุน(3)', 'ราคารวม(1)+(2)', 'ต้นทุนรวม(1)+(3)', 'จนท/แพทย์', 'ตำแหน่ง', 'อัพเดท'];
        $sheet1->fromArray($headers1, NULL, 'A1');

        $row = 2;
        foreach ($query->getResult() as $key => $val) {
            $d_codes   = explode(',', $val->d_code ?? '');
            $d_names   = explode(',', $val->d_name ?? '');
            $units     = explode(',', $val->unit ?? '');
            $c_prices  = explode(',', $val->c_price ?? '');
            $r_prices  = explode(',', $val->r_price ?? '');
            $sc_prices = explode(',', $val->sc_price ?? '');
            $sr_prices = explode(',', $val->sr_price ?? '');

            for ($i = 0; $i < count($d_codes); $i++) {
                if ($i == 0) {
                    $sheet1->setCellValue('A' . $row, $key + 1);
                    $sheet1->setCellValueExplicit('B' . $row, $val->pcucode, DataType::TYPE_STRING);
                    $sheet1->setCellValue('C' . $row, $val->hosname);
                    $sheet1->setCellValue('D' . $row, $val->d_service);
                    $sheet1->setCellValue('E' . $row, $val->pid);
                    $sheet1->setCellValue('F' . $row, $val->prename);
                    $sheet1->setCellValue('G' . $row, $val->fname);
                    $sheet1->setCellValue('H' . $row, $val->lname);
                    $sheet1->setCellValue('I' . $row, $val->birth);
                    $sheet1->setCellValue('J' . $row, $val->age);
                    $sheet1->setCellValue('K' . $row, $val->seq);
                    $sheet1->setCellValue('L' . $row, $val->symt);
                    $sheet1->setCellValue('M' . $row, $val->diag);
                    $sheet1->setCellValue('U' . $row, $val->fullname ?: $val->doctor1);
                    $sheet1->setCellValue('V' . $row, $val->officerposition);
                    $sheet1->setCellValue('W' . $row, date('Y-m-d H:i:s'));
                }

                $sheet1->setCellValueExplicit('N' . $row, $d_codes[$i], DataType::TYPE_STRING);
                $sheet1->setCellValue('O' . $row, $d_names[$i] ?? '');
                $sheet1->setCellValue('P' . $row, $units[$i] ?? 0);
                $sheet1->setCellValue('Q' . $row, $c_prices[$i] ?? 0);
                $sheet1->setCellValue('R' . $row, $r_prices[$i] ?? 0);
                $sheet1->setCellValue('S' . $row, $sc_prices[$i] ?? 0);
                $sheet1->setCellValue('T' . $row, $sr_prices[$i] ?? 0);
                $row++;
            }
        }

        // --- Sheet 2 ---
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('รายงานยา_DRUG');
        $headers2 = ['HOSCODE', 'หน่วยบริการ', 'วันให้บริการ', 'SEQ', 'รหัสยา JHCIS', 'รหัสยา 24 หลัก', 'ชื่อยา', 'จำนวน', 'ราคาต่อหน่วย', 'ราคาต้นทุน', 'ราคารวม', 'ราคาต้นทุนรวม', 'ผู้จ่ายยา', 'D_UPDATE'];
        $sheet2->fromArray($headers2, NULL, 'A1');

        $row2 = 2;
        foreach ($query2->getResult() as $val2) {
            $sheet2->setCellValue('A' . $row2, $val2->HOSPCODE);
            $sheet2->setCellValue('B' . $row2, $val2->HOSPNAME);
            $sheet2->setCellValue('C' . $row2, $val2->D_SERVICE);
            $sheet2->setCellValue('D' . $row2, $val2->SEQ);
            $sheet2->setCellValueExplicit('E' . $row2, $val2->DRUGCODE, DataType::TYPE_STRING);
            $sheet2->setCellValueExplicit('F' . $row2, $val2->DRUGCODE24, DataType::TYPE_STRING);
            $sheet2->setCellValue('G' . $row2, $val2->DRUGNAME);
            $sheet2->setCellValue('H' . $row2, $val2->UNIT);
            $sheet2->setCellValue('I' . $row2, $val2->COST);
            $sheet2->setCellValue('J' . $row2, $val2->REALCOST);
            $sheet2->setCellValue('K' . $row2, ($val2->REALCOST * $val2->UNIT));
            $sheet2->setCellValue('L' . $row2, ($val2->REALCOST * $val2->UNIT));
            $sheet2->setCellValue('M' . $row2, $val2->DOCTOR);
            $sheet2->setCellValue('N' . $row2, $val2->UPDATE);
            $row2++;
        }

        // Apply Styles
        foreach ([$sheet1, $sheet2] as $s) {
            $lastCol = $s->getHighestColumn();
            $lastRow = $s->getHighestRow();
            
            $s->getStyle("A1:{$lastCol}1")->applyFromArray($styleHeader);
            if ($lastRow >= 2) {
                $s->getStyle("A2:{$lastCol}{$lastRow}")->applyFromArray($styleData);
            }

            foreach (range('A', $lastCol) as $col) {
                $s->getColumnDimension($col)->setAutoSize(true);
            }
        }

        // ตั้งชื่อไฟล์ Excel
        $dateSuffix = ($dstart == $dend) ? $this->dateShortThai($dstart) : $this->dateShortThai($dstart) . '_' . $this->dateShortThai($dend);
        $filename   = "NCD-{$this->request->getPost('hospcode')}_" . str_replace(' ', '_', $this->request->getPost('hospname')) . "_{$dateSuffix}.xlsx";

        // สร้างโฟลเดอร์รองรับ หากยังไม่มีอยู่
        $uploadDir = WRITEPATH . 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $writer = new Xlsx($spreadsheet);
        $path   = $uploadDir . $filename;
        $writer->save($path);

        

        //return view('ajax/ajax-results-search', ['filename' => $filename]);
        return $this->response->setJSON([
            'status'   => 'success',
            'viewHTML' => view('response_html/res_success', ['filename' => $filename]),
            'path'     => base_url('writable/uploads/' . $filename)
        ]);
    }
}