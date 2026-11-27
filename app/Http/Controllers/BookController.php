<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookController extends Controller
{
    // GET /api/books - semua buku
    public function index(): JsonResponse
    {
        return response()->json(Book::latest('id')->get());
    }

    // POST /api/books - tambah buku (boleh dengan sampul)
    public function store(StoreBookRequest $request): JsonResponse
    {
        $data = $request->safe()->except('cover');

        // Jika ada sampul, simpan ke storage/app/private/covers
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'local');
        }

        $book = Book::create($data);

        return response()->json($book, 201);
    }

    // GET /api/books/{id} - satu buku
    public function show(string $id): JsonResponse
    {
        return response()->json($this->findBook($id));
    }

    // PATCH /api/books/{id} - ubah buku
    // Jika mengirim file, gunakan POST + field _method=PATCH
    public function update(UpdateBookRequest $request, string $id): JsonResponse
    {
        $book = $this->findBook($id);
        $data = $request->safe()->except('cover');

        if ($request->hasFile('cover')) {
            // Ganti sampul lama dengan sampul baru
            $this->deleteCover($book);
            $data['cover'] = $request->file('cover')->store('covers', 'local');
        }

        $book->update($data);

        return response()->json($book);
    }

    // DELETE /api/books/{id} - hapus buku beserta sampulnya
    public function destroy(string $id): JsonResponse
    {
        $book = $this->findBook($id);

        // Buku yang masih punya data peminjaman tidak boleh dihapus
        if ($book->loans()->exists()) {
            return response()->json([
                'message' => 'Buku tidak dapat dihapus karena masih memiliki data peminjaman',
            ], 409);
        }

        $this->deleteCover($book);
        $book->delete();

        return response()->json(['message' => 'Buku berhasil dihapus']);
    }

    // GET /api/books/{id}/cover - membuka sampul buku
    public function cover(string $id): StreamedResponse
    {
        $book = $this->findBook($id);

        if (! $book->cover || ! Storage::disk('local')->exists($book->cover)) {
            abort(404, 'Sampul tidak ditemukan');
        }

        // inline = gambar langsung tampil di browser / Postman
        return Storage::disk('local')->response($book->cover, basename($book->cover), [], 'inline');
    }

    // Mencari buku, jika tidak ada kirim 404
    private function findBook(string $id): Book
    {
        $book = Book::find($id);

        if (! $book) {
            abort(404, 'Buku tidak ditemukan');
        }

        return $book;
    }

    // Hapus file sampul dari storage (jika ada)
    private function deleteCover(Book $book): void
    {
        if ($book->cover) {
            Storage::disk('local')->delete($book->cover);
        }
    }
}
