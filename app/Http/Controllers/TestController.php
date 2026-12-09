<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{

    public function index()
    {
        $categories = [
            [
                'id' => '1',
                'name' => 'categoria1'
            ],
            [
                'id' => '2',
                'name' => 'categoria2'
            ]
        ];

        $categories = collect($categories)->map(function ($category) {
            return (object) $category;
        });
        return view('tasks.create', compact('categories'));
    }

    public function show()
    {
        $categories = [
            [
                'id' => '1',
                'name' => 'categoria1'
            ],
            [
                'id' => '2',
                'name' => 'categoria2'
            ]
        ];

        $categories = collect($categories)->map(function ($category) {
            return (object) $category;
        });
        $tasks = [
            (object) [
                'name' => 'Estudiar',
                'description' => 'Repassar les rutes i els controladors de Laravel.',
                'category' => $categories[0],
            ],
            (object) [
                'name' => 'Practicar',
                'description' => 'Crear un formulari Blade per editar una tasca.',
                'category' => $categories[1],
            ],
        ];

        return view('tasks.list', compact('tasks', 'categories'));
    }
}
