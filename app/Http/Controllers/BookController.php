<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Bookshelf;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['books'] = Book::all();       // ambil data
        return view('books.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() // menampilkan form inputannya
    {
        $data['bookshelves'] = Bookshelf::pluck('name', 'id');  // hanya ambil 2 kolom
        return view('books.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validasi data inputan dari form
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'year' => 'required|integer|digits:4|min:1900|max:'.(date('Y')),  # 2004, 1998
            'publisher' => 'required|max:255',
            'city'=> 'required|max:255',
            'bookshelf_id' => 'required',
            'cover' => 'required|image'
        ]);

        # proses upload file cover buku, jika inputan ada covernya
        if($request->hasFile('cover')){
            # buat path untuk menyimpan file cover buku
            $path = $request->file('cover')->storeAs(
                'cover_buku',   # nama folder
                'cover_buku_'.time(). '.' . $request->file('cover')->extension(),  # nama file
                'public'    # disk penyimpanan
            );

            # simpan path ke cover
            $validated['cover'] = basename($path);
        }

        # simpan data inputan ke database
        Book::create($validated);
        
        # buat notif ketika data berhasil diinput ke database
        $notif = array(
            'message' => 'Buku berhasil ditambahkan',
            'alert-type' => 'success'
        );

        # redirect ke halman daftar buku / masih di halaman form
        if($request->save){
            return redirect()->route('books.index')->with($notif);
        } else {
            return redirect()->route('books.create')->with($notif);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['book'] = Book::findOrFail($id);
        $data['bookshelves'] = Bookshelf::pluck('name', 'id');

        return view('books.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // validasi data inputan dari form
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:150',
            'year' => 'required|digits:4|integer|min:1900|max:'.(date('Y')), // Y: tahun sekarang
            'publisher' => 'required|max:100',
            'city' => 'required|max:75',
            'bookshelf_id' => 'required',
            'cover' => 'required|image',  
        ]);

        $book = Book::find($id);  // mencari data buku berdasarkan id

        // proses upload file cover buku
        if($request->hasFile('cover'))
        {
            // jika buku sudah memiliki cover, maka hapus file cover lama sebelum menyimpan file cover baru
            if($book->cover != null)
            {
                Storage::delete('storage/cover_buku/'. $book->cover);
            }
            
            // buat path untuk menyimpan file cover buku
            $path = $request->file('cover')->storeAs(
                'cover_buku',  // nama folder 
                'cover_buku_'.time(). '.' . $request->file('cover')->extension(),  // nama file dengan format cover_buku_timestamp.extension (cth: cover_buku_1623456789.jpg)
                'public'  // disk penyimpanan (sesuai dengan konfigurasi di config/filesystems.php)
            );

            // simpan path file cover buku ke dalam data yang akan disimpan ke database
            $validated['cover'] = basename($path);  // basename(): mengambil nama file saja dari path lengkap (cth: cover_buku_1623456789.jpg)
        }

        // mencari data buku berdasarkan id, kemudian mengupdate data buku dengan data yang sudah divalidasi
        Book::where('id', $id)->update($validated);  

        // buat notifikasi untuk menampilkan pesan sukses setelah buku berhasil ditambahkan
        $notification = array(
            'message' => 'Buku berhasil diubah',
            'alert-type' => 'success'
        );

        // redirect ke halaman daftar buku dengan membawa notifikasi
        if($request->save) // jika tombol save ditekan, maka redirect ke halaman daftar buku
        {
            return redirect()->route('books.index')->with($notification);
        } else {
            // jika tombol save and create another ditekan, maka redirect ke halaman form tambah
            return redirect()->route('books.create')->with($notification);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::find($id);  // mencari data buku berdasarkan id

        Storage::delete('public/cover_buku/'.$book->cover);  // menghapus file cover buku dari storage (sesuai dengan path yang sudah disimpan di database)

        $book->delete();  // menghapus data buku dari database

        // buat notifikasi untuk menampilkan pesan sukses setelah buku berhasil dihapus
        $notification = array(
            'message' => 'Buku berhasil dihapus',
            'alert-type' => 'success'
        );

        // redirect ke halaman daftar buku dengan membawa notifikasi
        return redirect()->route('books.index')->with($notification);
    }

    public function print(){
        $books = Book::all();
        $pdf = Pdf::loadView('books.print', ['books' => $books]);
        return $pdf->stream('data_buku.pdf');
    }
}
