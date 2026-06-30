<?php

use Illuminate\Support\Facades\Route;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/create', function () {
    return Post::create([
        'title' => 'Hello Laravel',
        'content' => 'Ini post pertama',
        'author' => 'Admin'
    ]);
});

Route::get('/posts', function () {
    return Post::all();
});

Route::get('/update', function () {
    Post::where('id', 1)->update([
        'title' => 'Updated Title'
    ]);

    return 'Data berhasil diupdate';
});

Route::get('/delete', function () {
    Post::query()->delete();
    return 'Semua data posts berhasil dihapus';
});

Route::get('/delete', function () {
    DB::table('comments')->delete();
    DB::table('posts')->delete();
    return 'Posts dan Comments berhasil dihapus';
});
Route::get('/comments', function () {
    return DB::table('comments')->get();
});

Route::get('/query', function () {
    return DB::table('posts')
        ->select('title', 'author')
        ->get();
});
