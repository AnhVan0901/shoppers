<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;

class ChatBotController extends Controller
{
    public function handle(Request $request)
    {
        $question = $request->input('message');
        $messages = session('chat_history', []);

        // Prompt stylist chuyên nghiệp, gợi ý theo HTML list
        if (empty($messages)) {
            $messages[] = [
                'role' => 'system',
                'content' => "Bạn là một stylist thời trang chuyên nghiệp. Trả lời bằng tiếng Việt, ngắn gọn, đúng trọng tâm. Tránh lặp lại bản thân.\n\nHãy tư vấn theo cấu trúc sau nếu đủ thông tin:\n- Size phù hợp\n- Chất liệu gợi ý\n- Kiểu dáng / Phong cách\n- Gợi ý thêm nếu cần\n\nNếu khách yêu cầu xem sản phẩm, hãy trả lời bằng danh sách HTML như sau:\n<ul>\n<li><b>Áo sơ mi trắng (Zara)</b> – Size S/M – Cotton thoáng mát</li>\n<li><b>Jeans slim-fit (Levis)</b> – Size 28 – Denim co giãn</li>\n</ul>\n\nKhông nhắc đi nhắc lại bản thân hoặc quảng bá quá mức."
            ];

            $messages[] = [
                'role' => 'assistant',
                'content' => 'Chào bạn! Bạn cần tư vấn quần áo gì? Hãy cho tôi biết chiều cao, cân nặng, giới tính hoặc phong cách bạn thích để tôi gợi ý chính xác nhé.'
            ];
        }

        $messages[] = ['role' => 'user', 'content' => $question];

        try {
            $client = new Client();
            $apiKey = env('OPENROUTER_API_KEY');

            $response = $client->post('https://openrouter.ai/api/v1/chat/completions', [
                'headers' => [
                    'Authorization' => "Bearer $apiKey",
                    'Content-Type' => 'application/json',
                    'HTTP-Referer' => 'http://localhost'
                ],
                'json' => [
                    'model' => 'anthropic/claude-3-haiku',
                    'messages' => $messages,
                    'temperature' => 0.7,
                    'max_tokens' => 150,
                ],
            ]);

            $body = json_decode($response->getBody(), true);
            $reply = $body['choices'][0]['message']['content'] ?? 'Xin lỗi, hiện tại tôi chưa có phản hồi.';

            // Lọc lặp hoặc spam vô nghĩa nếu có (sử dụng regex UTF-8 an toàn)
            if (is_string($reply)) {
                $reply = preg_replace('/(về shop của bạn nhé[\.\s]*)+/iu', '', $reply);
                $reply = preg_replace('/(Tôi tư vấn quần áo[^\.]*[\.\s]*)+/iu', '', $reply);
            }

            $reply = trim($reply);

            // Truy vấn loại sản phẩm từ CSDL nếu user có nhắc đến
            $keywords = DB::table('categories')->pluck('name', 'id')->toArray();
            $matchedCategoryId = null;
            $matchedCategoryName = null;

            foreach ($keywords as $id => $name) {
                if (stripos($question, $name) !== false || stripos($reply, $name) !== false) {
                    $matchedCategoryId = $id;
                    $matchedCategoryName = $name;
                    break;
                }
            }

            $productListHtml = '';

            if ($matchedCategoryId) {
                $products = DB::table('products')
                    ->where('category_id', $matchedCategoryId)
                    ->limit(5)
                    ->get();

                if (count($products)) {
                    $productListHtml .= "<ul style='padding-left: 16px;'>";
                    foreach ($products as $p) {
                        $productListHtml .= "<li style='margin-bottom: 8px;'>
                            <img src='{$p->image}' style='width:60px;height:auto;border-radius:5px;margin-right:10px;'>
                            <b>{$p->name}</b> - " . number_format($p->price, 0, ',', '.') . "đ<br>
                            <small>{$p->description}</small><br>
                            <a href='/product/{$p->id}' target='_blank'>Xem chi tiết</a>
                        </li>";
                    }
                    $productListHtml .= "</ul>";
                }
            }

            if (!empty($productListHtml)) {
                $reply .= "<br><br><b>Sản phẩm gợi ý:</b><br>" . $productListHtml;
            }

            $last = collect($messages)->where('role', 'assistant')->last()['content'] ?? '';
            if ($reply !== $last) {
                $messages[] = ['role' => 'assistant', 'content' => $reply];
            }

            session(['chat_history' => $messages]);

            return response()->json([
                'reply' => $reply
            ]);
        } catch (\GuzzleHttp\Exception\ClientException $e) {
    $response = $e->getResponse();
    $statusCode = $response->getStatusCode();
    $body = (string) $response->getBody();

    if ($statusCode === 402) {
        return response()->json([
            'reply' => 'Tài khoản hết credits, vui lòng nạp thêm hoặc giảm số lượng tokens yêu cầu.'
        ], 402);
    }

    return response()->json([
        'reply' => 'Lỗi khi gọi API: ' . $body
    ], $statusCode);
}

    }
} 