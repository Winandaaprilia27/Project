<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Presence;
class DashboardController extends Controller
{
    public function index(){
        $jumlahPresence = Presence::count();
        $jumlahStudent = Student::count();
        return view('dashboard',compact('jumlahStudent','jumlahPresence'));
    }
}
