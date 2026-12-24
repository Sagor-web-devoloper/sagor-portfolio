<?php
namespace App\Http\Controllers;
use App\Models\ChatbotAnswer;
use App\Support\Settings;
use Illuminate\Http\Request;
class ChatbotController extends Controller
{
    public function __invoke(Request $request)
    {
        $data = $request->validate(['message' => ['required', 'string', 'max:500']]);
        $message = mb_strtolower($data['message']);
        $answers = ChatbotAnswer::where('is_active', true)->orderBy('sort')->get();
        foreach ($answers as $answer) {
            foreach (array_filter(array_map('trim', explode(',', mb_strtolower($answer->keyword)))) as $keyword) {
                if ($keyword !== '' && str_contains($message, $keyword)) {
                    return response()->json(['reply' => $answer->answer]);
                }
            }
        }
        $whatsapp = Settings::get('whatsapp', '');
        $email = Settings::get('email', '');
        $reply = 'Thanks for asking! For a clear answer, please message me directly'
            . ($whatsapp ? " on WhatsApp ({$whatsapp})" : '')
            . ($email ? " or email {$email}" : '') . '.';
        return response()->json(['reply' => $reply]);
    }
}
