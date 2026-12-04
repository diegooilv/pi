<?php

class ChatBotController extends Controller
{
    private GroqService $service;
    private NavigationService $navigationService;

    public function __construct()
    {
        $this->service = new GroqService();
        $this->navigationService = new NavigationService();

    }

    public function index(): void
    {
        $navItems = $this->navigationService->getHeaderItems('chatbot');
        $this->view('ia', [
            'navItems' => $navItems,
            'question' => null,
            'answer' => null,
        ]);
    }

    public function form(): void
    {
        CsrfService::check();
        $question = trim($_POST['prompt'] ?? '');

        if (empty($question)) {
            header('Location: /ia');
            exit;
        }

        $chat = $this->service->chat([
            [
                'role' => 'user',
                'content' => $question
            ]
        ]);
        $answer = $this->service->getContent($chat);

        $navItems = $this->navigationService->getHeaderItems('chatbot');
        $this->view('ia', [
            'navItems' => $navItems,
            'question' => $question,
            'answer' => $answer,
        ]);
    }
}
