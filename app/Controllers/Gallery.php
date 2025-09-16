<?php
namespace App\Controllers;

class Gallery extends BaseController
{
    public function index()
    {
        $data = ['title' => 'Gallery Page'];
        return view('pages/gallery', $data);
    }
}
