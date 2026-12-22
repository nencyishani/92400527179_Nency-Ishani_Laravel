<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Treatment;

class HomeController extends Controller
{
    public function index() { return view('user.home', ['treatments' => Treatment::orderBy('treatment_name')->get()]); }
    public function show(Treatment $treatment) { return view('user.treatment', compact('treatment')); }
}
