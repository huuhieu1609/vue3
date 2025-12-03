<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Client;
use Illuminate\Support\Str;

class ChatBotController extends Controller
{
    public function reply(Request $request)
    {
        $userMessage = trim($request->input('message', ''));
        if ($userMessage === '') {
            return response()->json(['reply' => 'Bạn vui lòng nhập nội dung cần hỗ trợ nhé.']);
        }

        // 1) Nạp KB
        $disk = Storage::disk('private');
        if (!$disk->exists('faq_kb.json')) {
            return response()->json(['reply' => 'KB chưa tồn tại.'], 500);
        }
        $kb = json_decode($disk->get('faq_kb.json'), true);
        if (!is_array($kb)) {
            return response()->json(['reply' => 'KB không hợp lệ.'], 500);
        }

        // 2) Kiểm tra greeting
        if ($this->isGreeting($userMessage)) {
            return response()->json(['reply' => $kb['default_responses']['greeting'] ?? 'Xin chào! Tôi có thể giúp gì cho bạn?']);
        }

        // 3) Kiểm tra goodbye
        if ($this->isGoodbye($userMessage)) {
            return response()->json(['reply' => $kb['default_responses']['goodbye'] ?? 'Cảm ơn bạn đã liên hệ!']);
        }

        // 4) Fast-path - xử lý các câu hỏi thường gặp
        if ($fast = $this->fastPath($userMessage, $kb)) {
            return response()->json(['reply' => $fast]);
        }

        // 5) Gọi Gemini khi câu hỏi ngoài từ khoá nhanh
        $system = $this->buildSystemPrompt($kb);
        $payload = [
            'contents' => [
                [
                    'role'  => 'user',
                    'parts' => [
                        ['text' => $system],
                        ['text' => "Câu hỏi của khách: {$userMessage}"]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.2,
                'maxOutputTokens' => 500
            ]
        ];

        try {
            $client = new Client();
            $model = env('GEMINI_MODEL', 'gemini-1.5-flash-002');
            $res = $client->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                'query' => ['key' => env('GOOGLE_GEMINI_API_KEY')],
                'json'  => $payload,
                'timeout' => 12,
            ]);

            $data = json_decode($res->getBody()->getContents(), true);
            $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? ($kb['default_responses']['not_found'] ?? 'Xin lỗi, hiện tôi chưa có thông tin đó.');
            return response()->json(['reply' => $reply]);
        } catch (\Throwable $e) {
            // Fallback an toàn
            $hotline = $kb['hotline'] ?? '0123 456 789';
            return response()->json([
                'reply' => $kb['default_responses']['not_found'] ?? "Xin lỗi, hệ thống đang bận. Bạn có thể gọi hotline: {$hotline}"
            ]);
        }
    }

    private function isGreeting(string $q): bool
    {
        $t = Str::lower($q);
        $greetings = ['xin chào', 'chào', 'hello', 'hi', 'hey', 'chào bạn', 'xin chao', 'chao'];
        foreach ($greetings as $greet) {
            if (Str::contains($t, $greet)) {
                return true;
            }
        }
        return false;
    }

    private function isGoodbye(string $q): bool
    {
        $t = Str::lower($q);
        $goodbyes = ['cảm ơn', 'cam on', 'thank', 'tạm biệt', 'tam biet', 'bye', 'goodbye', 'hẹn gặp lại', 'hen gap lai'];
        foreach ($goodbyes as $bye) {
            if (Str::contains($t, $bye)) {
                return true;
            }
        }
        return false;
    }

    private function fastPath(string $q, array $kb): ?string
    {
        $t = Str::lower($q);
        $tn = Str::lower(Str::ascii($q)); // bắt cả không dấu

        $keywords = $kb['keywords'] ?? [];

        // Tìm kiếm sản phẩm
        if ($this->matchKeywords($t, $tn, $keywords['tim_kiem'] ?? [])) {
            return $kb['search_guide']['response'] ?? 'Bạn có thể tìm kiếm sản phẩm bằng thanh tìm kiếm ở đầu trang.';
        }

        // Danh mục
        if ($this->matchKeywords($t, $tn, $keywords['danh_muc'] ?? [])) {
            return $kb['categories_response'] ?? 'Chúng tôi có nhiều danh mục sản phẩm. Bạn muốn xem danh mục nào?';
        }

        // Flash Sale
        if ($this->matchKeywords($t, $tn, $keywords['flash_sale'] ?? [])) {
            return $kb['features']['response_flash_sale'] ?? $kb['features']['flash_sale'] ?? 'Flash Sale là chương trình khuyến mãi đặc biệt với giá ưu đãi.';
        }

        // Sản phẩm nổi bật
        if ($this->matchKeywords($t, $tn, $keywords['san_pham_noi_bat'] ?? [])) {
            return $kb['features']['response_featured'] ?? $kb['features']['featured_products'] ?? 'Sản phẩm nổi bật là những sản phẩm được yêu thích nhất.';
        }

        // Sản phẩm mới
        if ($this->matchKeywords($t, $tn, $keywords['san_pham_moi'] ?? [])) {
            return $kb['features']['response_new'] ?? $kb['features']['new_products'] ?? 'Sản phẩm mới là những sản phẩm vừa được cập nhật.';
        }

        // Giao hàng
        if ($this->matchKeywords($t, $tn, $keywords['giao_hang'] ?? [])) {
            return $kb['shipping']['response'] ?? 'Thông tin giao hàng: Miễn phí ship cho đơn hàng trên 500.000đ.';
        }

        // Thanh toán
        if ($this->matchKeywords($t, $tn, $keywords['thanh_toan'] ?? [])) {
            return $kb['payment']['response'] ?? 'Chúng tôi hỗ trợ nhiều phương thức thanh toán: COD, chuyển khoản, ví điện tử.';
        }

        // Bảo hành
        if ($this->matchKeywords($t, $tn, $keywords['bao_hanh'] ?? [])) {
            return $kb['warranty']['response'] ?? 'Chúng tôi có chính sách bảo hành chính hãng từ 12-24 tháng.';
        }

        // Liên hệ
        if ($this->matchKeywords($t, $tn, $keywords['lien_he'] ?? [])) {
            $contact = $kb['contact'] ?? [];
            return "📞 Hotline: " . ($contact['phone'] ?? $kb['hotline'] ?? '0123 456 789') . "\n" .
                   "📧 Email: " . ($contact['email'] ?? $kb['email'] ?? 'support@congcu.store') . "\n" .
                   "📍 Địa chỉ: " . ($contact['address'] ?? $kb['address'] ?? '123 Huỳnh Thúc Kháng, TP.Đà Nẵng');
        }

        // Giờ làm việc
        if ($this->matchKeywords($t, $tn, $keywords['gio_lam_viec'] ?? [])) {
            $contact = $kb['contact'] ?? [];
            return "Giờ làm việc: " . ($contact['working_hours'] ?? $kb['working_hours'] ?? '8:00–22:00 hàng ngày');
        }

        // Địa chỉ
        if ($this->matchKeywords($t, $tn, $keywords['dia_chi'] ?? [])) {
            return "📍 Địa chỉ: " . ($kb['contact']['address'] ?? $kb['address'] ?? '123 Huỳnh Thúc Kháng, TP.Đà Nẵng');
        }

        // Trợ giúp / Vui lòng
        if ($this->matchKeywords($t, $tn, $keywords['tro_giup'] ?? [])) {
            return $kb['default_responses']['vui_long'] ?? 'Vui lòng cho tôi biết bạn cần hỗ trợ về vấn đề gì?';
        }

        return null;
    }

    private function matchKeywords(string $t, string $tn, array $keywords): bool
    {
        foreach ($keywords as $keyword) {
            if (Str::contains($t, $keyword) || Str::contains($tn, Str::lower(Str::ascii($keyword)))) {
                return true;
            }
        }
        return false;
    }

    private function buildSystemPrompt(array $kb): string
    {
        $categories = '';
        if (isset($kb['categories']) && is_array($kb['categories'])) {
            $categories = collect($kb['categories'])->map(function ($cat) {
                return "- {$cat['name']}: {$cat['description']}";
            })->implode("\n");
        }

        $searchGuide = $kb['search_guide']['how_to_search'] ?? '';
        $shippingInfo = $kb['shipping']['response'] ?? '';
        $paymentInfo = $kb['payment']['response'] ?? '';
        $warrantyInfo = $kb['warranty']['response'] ?? '';

        return <<<PROMPT
Bạn là trợ lý CSKH của {$kb['brand']} - một website thương mại điện tử chuyên cung cấp các sản phẩm công nghệ, điện tử và phụ kiện chính hãng.

CHỈ dùng thông tin phía dưới để trả lời. Nếu câu hỏi nằm ngoài phạm vi, hãy nói lịch sự và mời khách gọi hotline.

THÔNG TIN CỬA HÀNG:
- Hotline: {$kb['hotline']}
- Email: {$kb['email']}
- Địa chỉ: {$kb['address']}
- Giờ làm việc: {$kb['working_hours']}

DANH MỤC SẢN PHẨM:
{$categories}

HƯỚNG DẪN TÌM KIẾM:
{$searchGuide}

THÔNG TIN GIAO HÀNG:
{$shippingInfo}

THÔNG TIN THANH TOÁN:
{$paymentInfo}

CHÍNH SÁCH BẢO HÀNH:
{$warrantyInfo}

YÊU CẦU TRẢ LỜI:
- Trả lời ngắn gọn, tự nhiên, thân thiện, bằng tiếng Việt
- Sử dụng emoji phù hợp để làm cho câu trả lời sinh động
- Nếu khách hỏi về sản phẩm cụ thể, hướng dẫn họ tìm kiếm trên website
- Nếu khách hỏi ngoài phạm vi (ví dụ tin tức, câu đố...), từ chối nhẹ nhàng và mời liên hệ hotline
- Luôn sẵn sàng hỗ trợ và tạo trải nghiệm mua sắm tốt nhất cho khách hàng

PROMPT;
    }
}
