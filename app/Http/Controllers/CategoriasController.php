<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Traits\HttpRequest;
class CategoriasController extends Controller
{
  use HttpRequest;
    public function get()
    {
      $categories = $this->HttpExternalApiGet('https://192.168.200.188:8443/categoria/')->json();
      return response()->json($categories);
    }
}
