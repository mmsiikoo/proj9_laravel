<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{

    public function index()
    {
        return Category::all();
    }

    public function store(Request $request)
    {
        //перевірка, чи надіслали назву категорії
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        //створення категорії в базі даних
        $category = Category::create($validated);

        return response()->json($category, 201);
    }
}
