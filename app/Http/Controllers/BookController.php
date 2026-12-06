<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class BookController extends Controller
{
    // Get all books
    public function allBooks() {
        // DB::table('books')->insert([
        //     'book' => 'Test Book',
        //     'quantity' => '20',
        //     'price' => '499.02',
        //     'sku' => 'test-book',
        // ]);

        // DB::table('books')->where('id', 14)->update([
        //     'book' => 'Test2 Book'
        // ]);

        // DB::table('books')->where('id', 14)->delete();

        // $books = DB::table('books')->take(3)->skip(2)->get();
        // dd($books); // Terminate the code execution
        // dump($books); // Continue running the script.
        // echo "<h2>The script is ended.</h2>";

        // foreach($books as $id => $book) {
        //     echo "<h3>" . $book->book . " | " . $book->quantity . " | " . $book->price . "</h3>";
        // }

        $books = DB::table('books')->get();
        return view('books.allbooks', compact('books'));
    }

    public function showBook(int $id = null) {
        if(!empty($id)) {
            $book = DB::table('books')->find($id);
            return view('books.show', compact('book'));
        } else {
            return redirect()->route('all.books')->with('error', 'Book id not found.');
        }
    }

    // Add new book form
    public function createBook() {
        return view('books.create');
    }

    // Add new book
    public function insertBook(Request $request) {
        $book = $request->validate([
            'book' => 'required',
            'price' => 'required|min:0',
            'quantity' => 'required|min:0'
        ]);

        $book['sku'] = Str::upper(Str::slug($book['book']) . '-' . Str::random(4));
        $book['created_at'] = now();
        $book['updated_at'] = now();

        $result = DB::table('books')->insert($book);

        if($result) {
            return redirect()->route('all.books')->with('success', 'Book successfully added.');
        } else {
            return redirect()->route('create.book')->with('error', 'Unable to save new book.');
        }
    }

    // Delete book
    public function deleteBook(int $id) {
        if(!empty($id)) {
            $result = DB::table('books')->where('id', $id)->delete();
            if($result) {
                return redirect()->route('all.books')->with('success', 'Book successfully deleted.');
            } else {
                return redirect()->route('all.books')->with('error', 'Unable to delete the book.');
            }
        } else {
            return redirect()->route('all.books')->with('error', 'Book id not found.');
        }
    }

    // Show edit book
    public function editBook(int $id) {
        if(!empty($id)) {
            $book = DB::table('books')->find($id);
            return view('books.edit', compact('book'));
        } else {
            return redirect()->route('all.books')->with('error', 'Book id not found.');
        }
    }

    // Update book
    public function updateBook(Request $request) {
        $book = $request->validate([
            'book' => 'required',
            'price' => 'required|min:0',
            'quantity' => 'required|min:0'
        ]);

        $book['sku'] = Str::upper(Str::slug($book['book']) . '-' . Str::random(4));
        $book['created_at'] = now();
        $book['updated_at'] = now();

        $result = DB::table('books')->where('id', $request->id)->update($book);

        if($result) {
            return redirect()->route('all.books')->with('success', 'Book successfully updated.');
        } else {
            return redirect()->route('create.book')->with('error', 'Unable to update the book.');
        }
    }
}
