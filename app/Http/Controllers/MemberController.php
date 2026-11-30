<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use App\Http\Resources\MemberResource;

class MemberController extends Controller
{
    /**
     * Menampilkan semua member beserta buku yang sedang dipinjam.
     */
    public function index()
    {
        $members = Member::with('books')->paginate(10);

        return MemberResource::collection($members);
    }

    /**
     * Menampilkan satu member beserta buku yang sedang dipinjam.
     */
    public function show(Member $member)
    {
        return new MemberResource($member->load('books'));
    }

    /**
     * Menambahkan member baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $member = Member::create($validated);

        return new MemberResource($member);
    }

    /**
     * Memperbarui data member.
     */
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $member->update($validated);

        return new MemberResource($member);
    }

    /**
     * Menghapus member.
     */
    public function destroy(Member $member)
    {
        $member->delete();

        return response()->json([
            'message' => 'Member berhasil dihapus'
        ]);
    }

    /**
     * Meminjam buku.
     */
    public function borrowBook(Request $request, Member $member)
    {
        // Validasi input book_id
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        // Cari buku berdasarkan ID
        $book = Book::findOrFail($request->book_id);

        // Periksa ketersediaan buku
        if (!$book->is_available) {
            return response()->json([
                'message' => 'Buku sedang dipinjam'
            ], 422);
        }

        // Hubungkan buku dengan member
        $book->member_id = $member->id;
        $book->is_available = false;
        $book->save();

        return response()->json([
            'message' => 'Buku berhasil dipinjam'
        ]);
    }

    /**
     * Mengembalikan buku.
     */
    public function returnBook(Member $member, Book $book)
    {
        // Periksa apakah buku dipinjam oleh member ini
        if ($book->member_id != $member->id) {
            return response()->json([
                'message' => 'Buku ini bukan pinjaman member tersebut'
            ], 403);
        }

        // Lepaskan relasi buku dari member
        $book->member_id = null;
        $book->is_available = true;
        $book->save();

        return response()->json([
            'message' => 'Buku berhasil dikembalikan'
        ]);
    }
}
