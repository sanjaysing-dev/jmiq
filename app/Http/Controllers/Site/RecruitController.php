<?php
namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class RecruitController extends Controller
{

    public function index(){
    return view('frontend.recruit.index');
    }

    public function createTest(){
    return view('frontend.recruit.create-test');
    }

    public function allTest(){
    return view('frontend.recruit.all-test');
    }

    public function addProblems(){
    return view('frontend.recruit.add-problems');
    }
    
}
