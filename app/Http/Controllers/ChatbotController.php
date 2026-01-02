<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    private $knowledgeBase = [
        'admission' => [
            'keywords' => ['admission', 'apply', 'application', 'admission process', 'how to apply', 'enrollment', 'enroll'],
            'response' => 'Our college admission process is straightforward. You can apply online through our website or visit our admission office. The admission requirements include: 1) High school diploma or equivalent, 2) Completed application form, 3) Transcripts, 4) Recommendation letters, and 5) Entrance exam scores (if applicable). Would you like more details about any specific requirement?'
        ],
        'courses' => [
            'keywords' => ['course', 'courses', 'program', 'programs', 'degree', 'what courses', 'available courses', 'study'],
            'response' => 'We offer a wide range of courses including Engineering, Business Administration, Computer Science, Arts, Sciences, and more. Each program is designed to provide quality education and practical experience. Which field are you interested in? I can provide more specific information about that program.'
        ],
        'fees' => [
            'keywords' => ['fee', 'fees', 'cost', 'tuition', 'price', 'how much', 'payment', 'scholarship'],
            'response' => 'Our tuition fees vary by program. We offer competitive pricing and various scholarship opportunities for deserving students. Financial aid and installment plans are also available. For specific fee details, please contact our finance office or would you like me to connect you with our admissions team?'
        ],
        'facilities' => [
            'keywords' => ['facility', 'facilities', 'library', 'lab', 'laboratory', 'hostel', 'canteen', 'sports', 'infrastructure'],
            'response' => 'Our college boasts modern facilities including a well-equipped library, state-of-the-art laboratories, comfortable hostels, sports facilities, cafeteria, auditorium, and computer labs with high-speed internet. We ensure a conducive learning environment for all students.'
        ],
        'location' => [
            'keywords' => ['location', 'address', 'where', 'place', 'campus', 'directions', 'how to reach'],
            'response' => 'Our college is located in a prime location with excellent connectivity. The exact address is: [Your College Address]. We are easily accessible by public transport. Would you like detailed directions or a campus map?'
        ],
        'contact' => [
            'keywords' => ['contact', 'phone', 'email', 'reach', 'talk', 'speak', 'office', 'help'],
            'response' => 'You can reach us through: Phone: [Your Phone Number], Email: [Your Email]. Our office hours are Monday to Friday, 9 AM to 5 PM. You can also visit our campus during these hours. Would you like to schedule a visit?'
        ],
        'greeting' => [
            'keywords' => ['hello', 'hi', 'hey', 'good morning', 'good afternoon', 'good evening', 'greetings'],
            'response' => 'Hello! Welcome to our college enquiry chatbot. I\'m here to help you with information about admissions, courses, fees, facilities, and more. How can I assist you today?'
        ],
        'thanks' => [
            'keywords' => ['thanks', 'thank you', 'appreciate', 'grateful'],
            'response' => 'You\'re welcome! Is there anything else you\'d like to know about our college?'
        ],
    ];

    public function index()
    {
        return view('chatbot.index');
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'session_id' => 'nullable|string',
        ]);

        $userMessage = $request->input('message');
        $sessionId = $request->input('session_id') ?? $this->generateSessionId();

        // Get or create conversation
        $conversation = Conversation::firstOrCreate(
            ['session_id' => $sessionId],
            [
                'user_ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'active',
            ]
        );

        // Save user message
        Message::create([
            'conversation_id' => $conversation->id,
            'content' => $userMessage,
            'sender_type' => 'user',
        ]);

        // Generate bot response
        $botResponse = $this->generateResponse($userMessage, $conversation);

        // Save bot response
        Message::create([
            'conversation_id' => $conversation->id,
            'content' => $botResponse,
            'sender_type' => 'bot',
        ]);

        return response()->json([
            'session_id' => $sessionId,
            'bot_response' => $botResponse,
        ]);
    }

    private function generateSessionId()
    {
        return Str::random(32);
    }

    private function generateResponse($userMessage, $conversation)
    {
        $message = strtolower($userMessage);

        // Check for enquiry submission
        if (preg_match('/submit|send|submit enquiry|finalize/i', $userMessage)) {
            return $this->handleEnquirySubmission($conversation, $userMessage);
        }

        // Check knowledge base
        foreach ($this->knowledgeBase as $topic => $data) {
            foreach ($data['keywords'] as $keyword) {
                if (strpos($message, $keyword) !== false) {
                    return $data['response'];
                }
            }
        }

        // Default response
        return "I understand you're asking about: \"$userMessage\". While I'm still learning, I can help you with information about admissions, courses, fees, facilities, location, and contact details. Could you please rephrase your question or ask about one of these topics? Alternatively, would you like to submit an enquiry and have our team contact you directly?";
    }

    private function handleEnquirySubmission($conversation, $userMessage)
    {
        // Check if enquiry already exists for this conversation
        $existingEnquiry = Enquiry::where('conversation_id', $conversation->id)->first();

        if ($existingEnquiry) {
            return "Thank you! We have already received your enquiry. Our team will contact you soon. Reference ID: ENQ-" . str_pad($existingEnquiry->id, 6, '0', STR_PAD_LEFT) . ". Is there anything else I can help you with?";
        }

        // Extract information from conversation messages (simplified)
        $messages = $conversation->messages()->where('sender_type', 'user')->get();
        $enquiryText = $messages->pluck('content')->implode(' ');

        // Create enquiry
        $enquiry = Enquiry::create([
            'conversation_id' => $conversation->id,
            'message' => $enquiryText,
            'status' => 'pending',
        ]);

        $conversation->update(['status' => 'completed']);

        return "Thank you for your enquiry! We have received your message and our team will get back to you within 24-48 hours. Your enquiry reference number is: ENQ-" . str_pad($enquiry->id, 6, '0', STR_PAD_LEFT) . ". You can use this reference number for future correspondence. Is there anything else I can help you with?";
    }

    public function getHistory(Request $request)
    {
        $sessionId = $request->input('session_id');

        if (!$sessionId) {
            return response()->json(['messages' => []]);
        }

        $conversation = Conversation::where('session_id', $sessionId)->first();

        if (!$conversation) {
            return response()->json(['messages' => []]);
        }

        $messages = $conversation->messages()
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($message) {
                return [
                    'content' => $message->content,
                    'sender_type' => $message->sender_type,
                    'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json(['messages' => $messages]);
    }
}
