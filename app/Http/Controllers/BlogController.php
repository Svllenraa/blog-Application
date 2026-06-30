<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post; // Import Model
use App\Models\User; // Import Model
use Illuminate\Support\Facades\DB; // Import Query Builder

class BlogController extends Controller
{
    public function index()
    {
        // 1. Buat User Dummy (Agar tidak error saat bikin Post)
        // Cek apakah user ID 1 ada, kalau tidak, buat baru.
        if (!User::find(1)) {
            User::create([
                'id' => 1,
                'name' => 'Admin',
                'email' => 'admin@test.com',
                'password' => bcrypt('123')
            ]);
        }

        // --- PRAKTEK MODUL BAGIAN 5.3 (ELOQUENT) [cite: 203-215] ---

        // CREATE
        $postBaru = Post::create(['title' => 'Judul Awal', 'content' => 'Isi...', 'user_id' => 1]);

        // UPDATE
        $postBaru->update(['title' => 'Judul Baru (Updated)']);

        // READ (Eloquent)
        $eloquentData = Post::where('user_id', 1)->get();


        // --- PRAKTEK MODUL BAGIAN 5.4 (QUERY BUILDER) [cite: 216-224] ---

        // JOIN Operation
        $queryBuilderData = DB::table('posts')
            ->join('users', 'posts.user_id', '=', 'users.id')
            ->select('posts.*', 'users.name as author')
            ->orderBy('posts.created_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'Praktek Modul 11 Berhasil',
            'hasil_eloquent' => $eloquentData,
            'hasil_query_builder' => $queryBuilderData
        ]);
    }
}
