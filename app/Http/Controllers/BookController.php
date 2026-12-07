<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    // Menampilkan seluruh buku
    public function index()
    {
        return response()->json(Book::latest()->get());
    }

    // Menambahkan buku dan sampul
    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')
                ->store('covers', 'local');
        }

        $book = Book::create($data);

        return response()->json($book, 201);
    }

    // Menampilkan detail buku
    public function show($id)
    {
        return response()->json($this->findBook($id));
    }

    // Mengubah buku dan mengganti sampul
    public function update(UpdateBookRequest $request, $id)
    {
        $book = $this->findBook($id);
        $data = $request->validated();
        $oldCover = $book->cover;

        unset($data['cover']);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')
                ->store('covers', 'local');
        }

        $book->update($data);

        if (isset($data['cover']) && $oldCover) {
            Storage::disk('local')->delete($oldCover);
        }

        return response()->json($book);
    }

    // Menghapus buku dan sampul
    public function destroy($id)
    {
        $book = $this->findBook($id);

        if ($book->loans()->exists()) {
            abort(422, 'Buku masih memiliki data peminjaman');
        }

        $cover = $book->cover;

        $book->delete();

        if ($cover) {
            Storage::disk('local')->delete($cover);
        }

        return response()->json([
            'message' => 'Buku berhasil dihapus'
        ]);
    }

    // Membuka sampul buku
    public function cover($id)
    {
        $book = $this->findBook($id);

        if (!$book->cover ||
            !Storage::disk('local')->exists($book->cover)) {
            abort(404, 'Sampul tidak ditemukan');
        }

        return response()->file(
            Storage::disk('local')->path($book->cover)
        );
    }

    // Mencari buku berdasarkan ID
    private function findBook($id)
    {
        $book = Book::find($id);

        if (!$book) {
            abort(404, 'Buku tidak ditemukan');
        }

        return $book;
    }
}