<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\Component;

class ChatWidget extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }
public function send(Request $request): JsonResponse
    {
        $message = $request->input('message');

        // Xử lý tin nhắn ở đây (lưu vào database, gọi AI API, etc.)

        // Fake response - thay bằng logic thực tế
        $responses = [
            'Xin chào! Tôi có thể giúp gì cho bạn?',
            'Cảm ơn bạn đã liên hệ!',
            'Tôi hiểu rồi. Còn gì khác không?',
            'Đó là một câu hỏi hay!',
            'Tôi sẽ giúp bạn giải quyết vấn đề này.'
        ];

        $response = $responses[array_rand($responses)];

        return response()->json([
            'success' => true,
            'response' => $response
        ]);
    }
     public function history(): JsonResponse
    {
        // Lấy lịch sử chat từ database
        $messages = []; // Thay bằng query thực tế

        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.chat-widget');
    }
}
