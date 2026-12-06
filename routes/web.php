<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SingleController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\TestingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/post', 'postpage');

Route::get('/posts/{id?}/comment/{commentid?}', function(string $id = null, string $comment = null) {
    if($id && $comment) {
        return "<h1>Post id: " . $id . " and comment is: ". $comment . "</h2>";
    } else {
        return "<h1>No id and comment found.</h1>";
    }
})->whereNumber('id');

Route::redirect('/post', '/test', 302);

Route::fallback(function() {
    return view('default');
});

function getUsers() {
    return [
        1 => ['name' => 'Nadim Ahmad', 'phone' => '9838078783', 'city' => 'Lucknow'],
        2 => ['name' => 'Rafeek Ahmad', 'phone' => '8787032686', 'city' => 'Amethi'],
        3 => ['name' => 'Safeek Ahmad', 'phone' => '8303870003', 'city' => 'Raebareli'],
    ];
}
Route::get('/test/{id?}', function(string $id = null) {
    $comment = "This is the page comment.";
    $users = getUsers();
    
    // return view('test', ['postid' => $id, 'comment' => $comment]);

    // return view('test')->with('postid', $id)->with('comment', $comment);

    // return view('test')->withPostid($id)->withComment($comment);

    return view('test', compact('id', 'comment', 'users'));
});

Route::get('/user/{id?}', function(string $id = null) {
    $users = getUsers();
    abort_if(!isset($users[$id]), 404);
    $user = $users[$id];
    return view('user', ['user' => $user]);
})->name('view.user');

Route::prefix('page')->group(function() {
    Route::get('/name/{name?}', function(string $name = "") {
        return "<h2>Your name is: $name</h2>";
    });
});

// @include directives routes
Route::view('/include/home', 'include.home')->name('include.home');
Route::view('/include/about', 'include.about')->name('include.about');
Route::view('/include/contact', 'include.contact')->name('include.contact');

// Template inheritance routes
Route::view('/home', 'home')->name('home');
Route::view('/about', 'about')->name('about');


Route::get('/products', [ProductController::class, 'showProducts']);
Route::get('product/{id?}', [ProductController::class, 'showProduct']);

// Route::controller(ProductController::class)->group(function() {
//     Route::get('/products', 'showProducts');
//     Route::get('product/{id?}', 'showProduct');
// });

Route::get('/testing', TestingController::class);

Route::get('/students', [StudentController::class, 'getStudents']);
Route::get('/student/{id?}', [StudentController::class, 'singleUser'])->name('single.user');

// Route::get('/test1/{id?}', function(string $id = null) {
//     $comment = "This is the test comment.";
//     return view('first', compact('id', 'comment'));
// });

Route::controller(TestController::class)->group(function() {
Route::get('/test1/{id?}/comment/{comment?}', 'Testing');
});

// Route::get('/test1/{id?}/comment/{comment?}', [TestController::class, 'Testing']);

Route::get('/single', SingleController::class);


// Route::get('/books', [BookController::class, 'books']);
// Route::view('/create-book', 'create-book');
// Route::post('/insert-book', [BookController::class, 'insertBook']);

Route::controller(BookController::class)->group(function() {
    Route::get('/books', 'allBooks')->name('all.books');
    Route::get('/show-book/{id?}', 'showBook')->name('show.book');
    Route::get('/add-book', 'createBook')->name('create.book');
    Route::post('/insert-book', 'insertBook')->name('insert.book');
    Route::get('/delete-book/{id}', 'deleteBook')->name('delete.book');
    Route::get('/edit-book/{id}', 'editBook')->name('edit.book');
    Route::post('/update-book', 'updateBook')->name('update.book');
});