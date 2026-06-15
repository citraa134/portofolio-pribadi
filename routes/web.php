<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/skills', function () {
    $skills = \App\Models\Skill::all();
    return view('skills', compact('skills'));
});

Route::get('/experience', function () {
    return view('experiences');
});

Route::get('/projects', function () {
    return view('projects');
});

Route::get('/contact', function () {
    return view('contact');
});