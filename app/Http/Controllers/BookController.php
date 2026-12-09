<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookController extends Controller
{
    // aturan validasi (dipakai tambah & edit supaya tidak ditulis dua kali)
    private function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|max:255',
            'author' => 'required|max:100',
            'published_year' => 'required|integer|digits:4',
            'stock' => 'required|integer|min:0',
            // validasi file: jenis, ekstensi, dan ukuran (dalam KB)
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'ebook' => 'nullable|file|mimes:pdf|max:5120',
        ];
    }

    private function messages(): array
    {
        return [
            'cover.image' => 'Sampul harus berupa gambar.',
            'cover.mimes' => 'Sampul harus berformat JPG, PNG, atau WEBP.',
            'cover.max' => 'Ukuran sampul maksimal 2 MB.',
            'cover.uploaded' => 'Upload sampul gagal. Ukuran file mungkin terlalu besar.',
            'ebook.file' => 'E-book harus berupa file.',
            'ebook.mimes' => 'E-book harus berformat PDF.',
            'ebook.max' => 'Ukuran PDF maksimal 5 MB.',
            'ebook.uploaded' => 'Upload PDF gagal. Ukuran file mungkin terlalu besar.',
        ];
    }

    public function index(Request $request)
    {
        $query = Book::with('category');

        // pencarian judul / penulis
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('author', 'like', "%$search%");
            });
        }

        // filter kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // withQueryString = supaya pencarian tidak hilang saat pindah halaman
        $books = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::all();

        return view('books.index', compact('books', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        unset($data['cover'], $data['ebook']); // file ditangani terpisah di bawah

        // sampul -> storage/app/public/covers (bisa dilihat publik)
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        // PDF -> storage/app/private/ebooks (tidak bisa dibuka langsung, harus lewat login)
        if ($request->hasFile('ebook')) {
            $data['ebook'] = $request->file('ebook')->store('ebooks', 'local');
        }

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate($this->rules(), $this->messages());
        unset($data['cover'], $data['ebook']);

        // sampul baru -> hapus sampul lama
        if ($request->hasFile('cover')) {
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        if ($request->hasFile('ebook')) {
            // PDF baru -> ganti yang lama
            if ($book->ebook) {
                Storage::disk('local')->delete($book->ebook);
            }
            $data['ebook'] = $request->file('ebook')->store('ebooks', 'local');
        } elseif ($request->boolean('remove_ebook')) {
            // centang "hapus PDF"
            if ($book->ebook) {
                Storage::disk('local')->delete($book->ebook);
            }
            $data['ebook'] = null;
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diubah.');
    }

    public function destroy(Book $book)
    {
        // buku yang pernah dipinjam tidak boleh dihapus (riwayat tetap aman)
        if ($book->loans()->count() > 0) {
            return back()->with('error', 'Buku tidak bisa dihapus karena sudah punya riwayat peminjaman.');
        }

        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }
        if ($book->ebook) {
            Storage::disk('local')->delete($book->ebook);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }

    // buka PDF langsung di browser
    public function ebook(Book $book)
    {
        if (!$book->ebook || !Storage::disk('local')->exists($book->ebook)) {
            abort(404, 'File PDF tidak ditemukan.');
        }

        return response()->file(Storage::disk('local')->path($book->ebook), [
            'Content-Type' => 'application/pdf',
        ]);
    }

    // unduh PDF sebagai file
    public function ebookDownload(Book $book)
    {
        if (!$book->ebook || !Storage::disk('local')->exists($book->ebook)) {
            abort(404, 'File PDF tidak ditemukan.');
        }

        return Storage::disk('local')->download($book->ebook, Str::slug($book->title) . '.pdf');
    }
}
