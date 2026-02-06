<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/select', function () {
    // $users = User::all();
     // $users = User::where('id', 1)->get();
    // $users = User::where('id', 3)->first();
    // $users = User::first();
    // $users = User::find(101);
    // $user = User::findOrFail(request('id'));
    // $user = User::where('name', request('name'))->firstOrFail();

    // dd($user);
});

Route::get('/where', function (User $user) {
    $filter = request('name');

    // $user = $user->where('email', '=', 'ikunde@example.com')->first();
    // $user = $user->where('email', 'ikunde@example.com')->first();
    // $users = $user->where('name', 'LIKE', "%{$filter}%")->get();
    // $users = $user->where('name', 'LIKE', "%{$filter}%")
    //                 ->whereIn('email', ['gcoelho730@gmail.com'])
    //                 ->get();
    $users = $user->where('name', 'LIKE', "{$filter}%")
                    ->orWhere(function ($query) use ($filter) {
                        $query->where('name', '=', 'Carlos');
                        $query->where('name', '=', $filter);
                    })->get();

    dd($users);
});

Route::get('/pagination', function () {
    $filter = request('filter');
    $totalPage = request('paginate', 10);
    $users = User::where('name', 'LIKE', "%{$filter}%")->paginate($totalPage);

    return $users;
});

Route::get('/orderby', function () {
    $users = User::orderBy('email', 'DESC')->get();

    return $users;
});

Route::get('/insert', function (Post $post, HttpRequest $request) {


    $user = User::create([
        'name' => 'gabriel',
        'email' => 'testexasad@teste.com',
        'password' => bcrypt('1234567')
    ]);
    $post->user_id = $user->id;
    $post->title = $request->name;
    $post->body = 'Conteúdo do post';
    $post->date = date('Y-m-d');
    $post->save();

    $posts = Post::get();

    return $posts;
});


Route::get('/insert2', function (Request $request) {
    $post = Post::create($request->all());

    $posts = Post::get();

    return $posts;
});
