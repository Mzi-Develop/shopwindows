<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = [
            [
                'name' => 'VEKA SoftLine 82',
                'image' => '/images/windows/veka-softline-82.jpg',
                'category' => 'Пластиковые окна'
            ],
            [
                'name' => 'VEKA SoftLine 70', 
                'image' => '/images/windows/veka-softline-70.jpg',
                'category' => 'Пластиковые окна'
            ]
        ];

        $laminationOptions = [
            ['id' => 1, 'name' => 'Золотой дуб', 'image' => '/images/lamination/golden-oak.jpg'],
            ['id' => 2, 'name' => 'Темный дуб', 'image' => '/images/lamination/dark-oak.jpg'],
            ['id' => 3, 'name' => 'Орех', 'image' => '/images/lamination/walnut.jpg'],
        ];

        $faqs = [
            [
                'question' => 'Сколько по времени занимает изготовление пластиковых окон?',
                'answer' => 'Срок изготовления стандартных окон составляет 3-5 рабочих дней.'
            ],
            [
                'question' => 'Можно ли отремонтировать пластиковые окна?',
                'answer' => 'Да, большинство неисправностей подлежат ремонту.'
            ]
        ];

        $advantages = [
            [
                'title' => 'Контроль качества',
                'description' => 'VEKA осуществляет сложный многоступенчатый контроль качества.',
                'icon' => '✅'
            ],
            [
                'title' => 'Дизайн и долговечность', 
                'description' => 'Высококачественный пластик, устойчивый к воздействиям внешней среды.',
                'icon' => '🎨'
            ]
        ];

        return view('home', compact('products', 'laminationOptions', 'faqs', 'advantages'));
    }
}