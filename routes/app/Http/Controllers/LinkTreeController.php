<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LinkTreeController extends Controller
{
    /**
     * Exibe a página principal do LinkTree
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $userData = [
            'name' => 'Nome do usuário',
            'description' => 'Uma descrição onde o usuário pode falar sobre seu trabalho ou deixar informações que ache importante',
            'avatar' => 'https://placehold.co/150',
            'links' => [
                ['title' => 'Minha loja', 'url' => '#'],
                ['title' => 'Outras redes sociais', 'url' => '#'],
                ['title' => 'Links afiliados', 'url' => '#'],
                ['title' => 'PROMOÇÃO', 'url' => '#'],
                ['title' => 'Contato', 'url' => '#'],
            ],
            'socialIcons' => [
                ['icon' => 'fab fa-instagram', 'url' => '#'],
                ['icon' => 'fab fa-facebook-f', 'url' => '#'],
                ['icon' => 'fab fa-whatsapp', 'url' => '#'],
                ['icon' => 'fab fa-twitter', 'url' => '#'],
                ['icon' => 'fab fa-youtube', 'url' => '#'],
            ]
        ];
        
        return view('linktree.home', $userData);
    }
}