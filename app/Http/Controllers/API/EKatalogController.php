<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EkatalogController extends Controller
{
    private $apiKey;

    public function __construct()
    {
        $this->apiKey = env('EKATALOG_API_KEY');
    }

    public function getToken($username, $password)
    {
        if (session()->has('ekatalog_token')) {
            return session('ekatalog_token');
        }

        $response = Http::post('http://34.101.235.69/ekatalog/apiv1/request_token', [
            'username' => $username,
            'password' => $password,
        ]);

        if ($response->successful()) {
            $token = $response->json('token');
            if ($token) {
                session(['ekatalog_token' => $token]);
                return $token;
            }
        }

        return null;
    }

    public function getTenagaKerja($sessionToken, $offset = 0)
    {
        $response = Http::withHeaders([
            'X-DreamFactory-Api-Key' => $this->apiKey,
            'X-DreamFactory-Session-Token' => $sessionToken,
        ])->get('http://34.101.235.69/ekatalog/apiv1/datatable/tenagakerja', [
            'offset' => $offset,
        ]);

        if ($response->successful()) {
            return $response->json('resource', []);
        }

        return [];
    }

    public function filterData(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = $request->input('username');
        $password = $request->input('password');

        $token = $this->getToken($username, $password);

        if (!$token) {
            return response('Gagal mendapatkan token', 500);
        }

        $data = $this->getTenagaKerja($token);

        $filtered = array_filter($data, function ($item) {
            return isset($item['provinsi_id'], $item['kabkota_id'], $item['tenagakerja']) &&
                $item['provinsi_id'] == 11 &&
                $item['kabkota_id'] == 1171 &&
                stripos($item['tenagakerja'], 'sopir') !== false;
        });

        $html = '<table border="1" class="table table-striped">';
        $html .= '<thead><tr><th>No</th><th>Provinsi</th><th>Kabupaten/Kota</th><th>Tenaga Kerja</th><th>Kode</th><th>Satuan</th><th>Harga OH</th><th>Harga OJ</th><th>Sumber Data</th></tr></thead><tbody>';

        $no = 1;
        foreach ($filtered as $item) {
            $html .= '<tr>';
            $html .= '<td>' . $no++ . '</td>';
            $html .= '<td>' . htmlspecialchars($item['provinsi'] ?? '-') . '</td>';
            $html .= '<td>' . htmlspecialchars($item['kabkota'] ?? '-') . '</td>';
            $html .= '<td>' . htmlspecialchars($item['tenagakerja'] ?? '-') . '</td>';
            $html .= '<td>' . htmlspecialchars($item['kode'] ?? '-') . '</td>';
            $html .= '<td>' . htmlspecialchars($item['satuan'] ?? '-') . '</td>';
            $html .= '<td>' . htmlspecialchars($item['harga_oh'] ?? '-') . '</td>';
            $html .= '<td>' . htmlspecialchars($item['harga_oj'] ?? '-') . '</td>';
            $html .= '<td>' . htmlspecialchars($item['sumber_data'] ?? '-') . '</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';

        return response($html, 200)->header('Content-Type', 'text/html');
    }

    public function hargaTenagaKerja($data)
    {
        $filteredKeys = [];
        $result = [];

        foreach ($data as $item) {
            if (!isset($item['provinsi'], $item['kabkota'], $item['tenagakerja'], $item['harga_oh'])) {
                continue;
            }

            $key = $item['provinsi'] . '|' . $item['kabkota'];

            if (count($filteredKeys) < 5 || in_array($key, $filteredKeys)) {
                if (!in_array($key, $filteredKeys)) {
                    $filteredKeys[] = $key;
                }

                $harga = $item['harga_oh'];

                if (!isset($result[$harga])) {
                    $result[$harga] = [];
                }

                $result[$harga][] = [
                    'provinsi' => $item['provinsi'],
                    'kabkota' => $item['kabkota'],
                    'tenagakerja' => $item['tenagakerja'],
                ];
            }
        }

        krsort($result);

        return response()->json($result);
    }
}
