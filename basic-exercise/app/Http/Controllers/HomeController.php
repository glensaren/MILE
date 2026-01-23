<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        
        if ($user) {
            try {
                $myThingsCount = $user->things()->count();
                $assignedThingsCount = $user->assignedThings()->count();
            } catch (\Exception $e) {
                $myThingsCount = 0;
                $assignedThingsCount = 0;
            }
        } else {
            $myThingsCount = 0;
            $assignedThingsCount = 0;
        }
        return view('home', compact('myThingsCount', 'assignedThingsCount', 'user'));
    }
}