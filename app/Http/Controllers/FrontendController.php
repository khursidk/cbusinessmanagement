<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\Blog;

class FrontendController extends Controller
{
  public function index()
    {
        $latestBlogs = Blog::published()
                           ->latest('published_at')
                           ->take(2)
                           ->get();

        return view('frontend.index', compact('latestBlogs'));
    }
    public function contact(){
        return view('frontend.contact');
    }
    public function getconsult(){
        return view('frontend.getconsult');
    }
    public function about(){
        return view('frontend.about');
    }
    public function courses(){
        return view('frontend.courses');
    }
    public function service(){
        return view('frontend.service');
    }
    public function hrservice(){
        return view('frontend.hrservice');
    }
    public function businessAnalysis()
{
    return view('frontend.business-analysis');
}

public function strategicPlanning()
{
    return view('frontend.strategic-planning');
}

public function hrServices()
{
    return view('frontend.hrservice');
}

public function financialManagement()
{
    return view('frontend.financial-management');
}

public function legalCompliance()
{
    return view('frontend.legal-compliance');
}

public function training()
{
    return view('frontend.training');
}

public function businessConsulting()
{
    return view('frontend.business-consulting');
}

public function managementConsulting()
{
    return view('frontend.management-consulting');
}

public function organisationalStrategy()
{
    return view('frontend.organisational-strategy');
}

public function businessPlanning()
{
    return view('frontend.business-planning');
}

    public function registerpage(){
        return view('frontend.register');
    }
    public function gallery(){
         $galleries = Gallery::latest()->paginate(12);
 
        return view('frontend.gallery',compact('galleries'));
    }
}
