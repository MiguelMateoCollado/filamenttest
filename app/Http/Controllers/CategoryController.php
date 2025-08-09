<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function get()
    {
        $categories = Category::all();
        return response()->json($categories);
    }
}
