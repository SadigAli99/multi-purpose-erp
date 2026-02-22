<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Dashboard');
    }

    public function index()
    {
        return view('pages.dashboard');
    }

    public function calendar()
    {
        return view('pages.calendar');
    }

    public function form()
    {
        return view('pages.form');
    }

    public function icon()
    {
        return view('pages.icon');
    }

    public function table()
    {
        return view('pages.table');
    }

    public function ui_element()
    {
        return view('pages.ui-element');
    }
}
