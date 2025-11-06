<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class HomeController extends Controller {
    public function index()
    {
        $viewData = [];
        $viewData["title"] = "Trang chủ - ShoeStore";
        $viewData["subtitle"] = "Trang chủ";
        return view('home.index')->with("viewData", $viewData);
    }

    public function about()
    {
        $viewData = [];
        $viewData["title"] = "Giới thiệu - ShoeStore";
        $viewData["subtitle"] = "Câu chuyện của chúng tôi";
        $viewData["description"] = "Đây là trang giới thiệu";
        $viewData["author"] = "Phát triển bởi aka-TTK";
        return view('home.about')->with("viewData", $viewData);
    }

    public function contact()
    {
        $viewData = [];
        $viewData["title"] = "Liên hệ - ShoeZone";
        $viewData["subtitle"] = "Liên hệ";
        $viewData["description"] = "Đây là trang liên hệ";
        return view('home.contact')->with("viewData", $viewData);
    }
}