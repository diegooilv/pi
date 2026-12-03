<?php
class NavigationService
{
    private const PUBLIC_ITEMS = [
        'Início' => '/',
        'Posts' => '/posts',
        'Materiais' => '/materials',
        'Filósofos' => '/philosophers',
        'Assistente IA' => '/ia',
        'Sobre' => '/about',
        'Contato' => '/contact',
    ];

    private const USER_ITEMS = [
        'Início' => '/',
        'Posts' => '/posts',
        'Materiais' => '/materials',
        'Filósofos' => '/philosophers',
        'Assistente IA' => '/ia',
        'Meu painel' => '/dashboard',
        'Meu perfil' => '/profile',
        'Sair' => '/logout',
    ];

    private const ADMIN_ITEMS = [
        'Início' => '/',
        'Posts' => '/posts',
        'Materiais' => '/materials',
        'Filósofos' => '/philosophers',
        'Assistente IA' => '/ia',
        'Painel administrativo' => '/admin',
        'Meu perfil' => '/profile',
        'Sair' => '/logout',
    ];

    private const ACTIVE_ITEMS = [
        'home' => 'Início',
        'posts' => 'Posts',
        'post' => 'Posts',
        'post_form' => 'Posts',
        'materials' => 'Materiais',
        'material' => 'Materiais',
        'material_form' => 'Materiais',
        'philosophers' => 'Filósofos',
        'philosopher' => 'Filósofos',
        'chatbot' => 'Assistente IA',
        'about' => 'Sobre',
        'contact' => 'Contato',
        'dashboard' => 'Meu painel',
        'profile' => 'Meu perfil',
        'admin' => 'Painel administrativo',
        'admin_overview' => 'Painel administrativo',
        'admin_posts' => 'Painel administrativo',
        'admin_materials' => 'Painel administrativo',
        'admin_users' => 'Painel administrativo',
        'admin_reports' => 'Painel administrativo',
    ];

    public function getHeaderItems(string $page): array
    {
        $auth = $_SESSION['auth'] ?? null;

        if (!is_array($auth)) {
            $items = self::PUBLIC_ITEMS;
            if ($page !== 'login') {
                $items['Entrar'] = '/login';
            }
            if ($page !== 'signup') {
                $items['Criar conta'] = '/signup';
            }
        } elseif (($auth['role'] ?? 'user') === 'admin') {
            $items = self::ADMIN_ITEMS;
        } else {
            $items = self::USER_ITEMS;
        }

        if (is_array($auth)) {
            if (in_array($page, ['posts', 'post'], true)) {
                $items['Criar post'] = '/post/create';
            }
            if (in_array($page, ['materials', 'material'], true)) {
                $items['Adicionar material'] = '/materials/create';
            }
        }

        $activeItem = self::ACTIVE_ITEMS[$page] ?? null;
        if ($activeItem !== null && isset($items[$activeItem])) {
            $items[$activeItem] = [
                'href' => $items[$activeItem],
                'class' => 'active',
            ];
        }

        return $items;
    }
}
