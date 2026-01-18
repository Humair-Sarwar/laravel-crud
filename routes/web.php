<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController; 
use App\Http\Controllers\BlogController; 
use App\Http\Controllers\LectureController; 

Route::get('/', [HomeController::class, 'index']);






Route::get('blog-post', [BlogController::class, 'index']);


Route::resource('lecture', LectureController::class, ['parameters'=>['lecture'=>'id']]);


Route::get('showLayout', [BlogController::class, 'layout']);





Route::get('create-blog', [BlogController::class, 'createBlog']);


Route::post('add-new-blog', [BlogController::class, 'addNewBlog']);



Route::get('get-edit-blog-data/{id}', [BlogController::class, 'editBlog']);


Route::post('update-new-blog/{id}', [BlogController::class, 'updateBlog']);


Route::get('delete-blog-data/{id}', [BlogController::class, 'deleteBlog']);


Route::get('view-blog-data/{id}', [BlogController::class, 'viewBlogData']);