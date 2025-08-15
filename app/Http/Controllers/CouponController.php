<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function getBlogGiamGiaVouchers()
    {
        $url = 'https://api-portal.bloggiamgia.vn/api/voucher?sort=totalClick,DESC&page=2&slugSupplier=shopee';

        $ch = curl_init(); // Khởi tạo cURL
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Origin: https://bloggiamgia.vn',
            'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36'
        ]);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpcode == 200) {
            $data = json_decode($response, true); // Chuyển JSON về mảng PHP
            return response()->json($data);
        } else {
            return response()->json([
                'error' => 'Không lấy được dữ liệu',
                'status_code' => $httpcode
            ]);
        }
    }
}
