<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    // Menampilkan seluruh peminjaman milik pengguna
    public function index(Request $request)
    {
        $loans = $request->user()->loans()
            ->with('book')->latest()->get();

        return response()->json($loans);
    }

    // Menambahkan peminjaman
    public function store(StoreLoanRequest $request)
    {
        $data = $request->validated();

        return DB::transaction(function () use ($request, $data) {
            $book = Book::lockForUpdate()
                ->findOrFail($data['book_id']);

            if ($book->stok <= 0) {
                abort(422, 'Stok buku habis');
            }

            $loan = $request->user()->loans()->create([
                'book_id' => $book->id,
                'tanggal_pinjam' => $data['tanggal_pinjam'],
                'tanggal_kembali' => null,
                'status' => 'Dipinjam',
            ]);

            $book->decrement('stok');

            return response()->json($loan, 201);
        });
    }

    // Menampilkan detail peminjaman
    public function show(Request $request, $id)
    {
        $loan = $this->findOwnedLoan($request, $id);

        return response()->json($loan->load('book'));
    }

    // Mengubah status peminjaman
    public function update(UpdateLoanRequest $request, $id)
    {
        return DB::transaction(function () use ($request, $id) {
            $loan = $this->findOwnedLoan($request, $id, true);
            $data = $request->validated();

            if ($data['status'] === 'Dikembalikan') {
                $request->validate([
                    'tanggal_kembali' => [
                        'required',
                        'date',
                        'after_or_equal:' . $loan->tanggal_pinjam
                    ],
                ]);
            }

            if ($loan->status === 'Dikembalikan'
                && $data['status'] === 'Dipinjam') {
                abort(422, 'Buat peminjaman baru untuk meminjam kembali');
            }

            if ($loan->status === 'Dipinjam'
                && $data['status'] === 'Dikembalikan') {
                $loan->book()->increment('stok');
            }

            if ($data['status'] === 'Dipinjam') {
                $data['tanggal_kembali'] = null;
            }

            $loan->update($data);

            return response()->json($loan);
        });
    }

    // Menghapus peminjaman
    public function destroy(Request $request, $id)
    {
        return DB::transaction(function () use ($request, $id) {
            $loan = $this->findOwnedLoan($request, $id, true);

            if ($loan->status === 'Dipinjam') {
                $loan->book()->increment('stok');
            }

            $loan->delete();

            return response()->json([
                'message' => 'Peminjaman berhasil dihapus'
            ]);
        });
    }

    // Mengecek kepemilikan peminjaman
    private function findOwnedLoan(
        Request $request, $id, bool $lock = false
    ) {
        $query = Loan::query();

        if ($lock) {
            $query->lockForUpdate();
        }

        $loan = $query->find($id);

        if (!$loan) {
            abort(404, 'Peminjaman tidak ditemukan');
        }

        if ($loan->user_id != $request->user()->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses peminjaman ini');
        }

        return $loan;
    }
}