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
            'pergunta' => null,
            'resposta' => null,
        ]);
    }

    public function form(): void
    {
        CsrfService::check();
        $pergunta = trim($_POST['prompt'] ?? '');

        if (empty($pergunta)) {
            header('Location: /ia');
            exit;
        }

        $chat = $this->service->chat([
            [
                'role' => 'user',
                'content' => $pergunta
            ]
        ]);
        $resposta = $this->service->getContent($chat);

        $navItems = $this->navigationService->getHeaderItems('chatbot');
        $this->view('ia', [
            'navItems' => $navItems,
            'pergunta' => $pergunta,
            'resposta' => $resposta,
        ]);
    }
}
