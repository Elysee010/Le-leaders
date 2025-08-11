<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('services', compact('services'));
    }

     public function tourisme()
    {
        return view('tourisme');
    }

    public function residence()
    {
        return view('residence');
    }

    public function vehicule()
    {
        return view('vehicule');
    }
}
