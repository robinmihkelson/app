<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\inertia;

class FileUploadController extends Controller
{

    public function index() {
        return Inertia::render('settings/Documents');
    }

    public function store(Request $request)
    {
        $request->user()->addMediaFromRequest('file')->toMediaCollection('documents');
        // $request->file('file')->store("documents/{$request->user()->id}");

        // dd($path);
    }
};
