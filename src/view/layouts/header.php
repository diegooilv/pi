<?php
function renderHeader(
    array $items,
    string $ulClass = "header-menu",
    string $liClass = "header-item",
    string $aClass = "header-link"
) {
    $ulClass = htmlspecialchars($ulClass, ENT_QUOTES, 'UTF-8');
    $liClass = htmlspecialchars($liClass, ENT_QUOTES, 'UTF-8');
    $aClass = htmlspecialchars($aClass, ENT_QUOTES, 'UTF-8');
    $html = "<header class='header'>";
    $html .= "<a href='/' class='header-image'><img src='/assets/noesis.png' alt='Logo do Site'></a>";
    $html .= "<button class='header-toggle' type='button' aria-label='Abrir menu de navegação' aria-controls='header-menu' aria-expanded='false'>";
    $html .= "<span></span><span></span><span></span>";
    $html .= "</button>";
    $html .= "<nav class='header-navigation' aria-label='Navegação principal'>";
    $html .= "<ul id='header-menu' class='{$ulClass}'>";

    foreach ($items as $text => $item) {
        $link = is_array($item) ? $item['href'] : $item;
        $extraClass = is_array($item) ? $item['class'] : '';

        $link = htmlspecialchars($link, ENT_QUOTES, 'UTF-8');
        $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        $extraClass = htmlspecialchars($extraClass, ENT_QUOTES, 'UTF-8');

        $html .= "
            <li class='{$liClass}'>
                <a class='{$aClass} {$extraClass}' href='{$link}'>{$text}</a>
            </li>
        ";
    }

    $html .= "</ul>";
    $html .= "</nav>";
    $html .= "<script src='/assets/js/navigation.js' defer></script>";
    $html .= "</header>";

    return $html;
}
