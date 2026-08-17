<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class HcodeService extends BaseController
{
    private $authUrl = 'https://hcode.moph.go.th/api/token/'; 
    private $apiUrl  = 'https://hcode.moph.go.th/api/v1/hospitals'; 

    private function getAccessToken()
    {
        if ($token = cache('hcode_access_token')) {
            return $token;
        }

        $client = \Config\Services::curlrequest();

        try {
            // ✅ แก้ไข: ใช้ $this->authUrl แทน $authUrl
            $response = $client->request('POST', $this->authUrl, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept'       => 'application/json'
                ],
                'json' => [
                    'username' => getenv('moph.hcode.username'),
                    'password' => getenv('moph.hcode.password'),
                ],
                'http_errors' => false
            ]);

            $result = json_decode($response->getBody(), true);

            if (isset($result['access_token'])) {
                $expiresIn = $result['expires_in'] ?? 3600;
                cache()->save('hcode_access_token', $result['access_token'], $expiresIn - 60);

                return $result['access_token'];
            }

            return null;
        } catch (\Exception $e) {
            log_message('error', 'HCODE Token Error: ' . $e->getMessage());
            return null;
        }
    }

    // Route Action สำหรับส่งข้อมูลหน่วยบริการให้ Frontend (AJAX)
    public function getHospitals()
    {
        $token = $this->getAccessToken();

        if (!$token) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'ไม่สามารถขอ Access Token จากระบบ HCODE ได้'
            ]);
        }

        $client = \Config\Services::curlrequest();

        try {
            // ยิงไปดึงข้อมูลหน่วยบริการโดยใช้ Bearer Token
            $response = $client->request('GET', $this->apiUrl, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Accept'        => 'application/json'
                ],
                'query' => [
                    'province_code' => '34', // ตัวอย่าง: รหัสจังหวัดอุบลราชธานี (หรือกรองตามพื้นที่ต้องการ)
                ],
                'http_errors' => false
            ]);

            $data = json_decode($response->getBody(), true);
            return $this->response->setJSON($data);

        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
    
    public function test()
    {
        $client = \Config\Services::curlrequest();

        $username = getenv('moph.hcode.username');
        $password = getenv('moph.hcode.password');

        try {

            $response = $client->request(
                'POST',
                'https://hcode.moph.go.th/api/token/',
                [
                    'headers' => [
                        'Accept' => 'application/json',
                    ],

                    // สำคัญมาก: ต้องใช้ multipart
                    'multipart' => [
                        [
                            'name'     => 'username',
                            'contents' => $username,
                        ],
                        [
                            'name'     => 'password',
                            'contents' => $password,
                        ],
                    ],

                    'http_errors' => false,

                    // Localhost ทดสอบได้
                    'verify' => false,

                    'timeout' => 30,
                ]
            );

            $statusCode = $response->getStatusCode();
            $rawBody    = (string) $response->getBody();

            $body = json_decode($rawBody, true);

            // ==========================
            // SUCCESS
            // ==========================
            if ($statusCode === 200 && isset($body['access'])) {

                return $this->response->setJSON([
                    'test_status'   => 'SUCCESS',
                    'http_code'     => $statusCode,
                    'access_token'  => $body['access'],
                    'refresh_token' => $body['refresh'] ?? null,
                ]);
            }

            // ==========================
            // FAILED
            // ==========================
            return $this->response
                ->setStatusCode($statusCode)
                ->setJSON([
                    'test_status' => 'FAILED',
                    'http_code'   => $statusCode,
                    'raw_body'    => $rawBody,
                    'json_body'   => $body,
                ]);

        } catch (\Throwable $e) {

            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'test_status' => 'ERROR_EXCEPTION',
                    'message'     => $e->getMessage(),
                ]);
        }
    }
}