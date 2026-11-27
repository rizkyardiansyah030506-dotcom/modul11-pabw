<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;
use App\Models\Loan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    // GET /api/loans - semua peminjaman
    public function index(): JsonResponse
    {
        return response()->json(
            Loan::with(['book', 'user:id,name'])->latest('id')->get()
        );
    }

    // POST /api/loans - tambah peminjaman
    public function store(StoreLoanRequest $request): JsonResponse
    {
        // user_id otomatis diisi dengan ID pengguna yang login
        $loan = $request->user()->loans()->create($request->validated());

        return response()->json($loan->refresh(), 201);
    }

    // GET /api/loans/{id} - satu peminjaman
    public function show(string $id): JsonResponse
    {
        return response()->json($this->findLoan($id)->load(['book', 'user:id,name']));
    }

    // PATCH /api/loans/{id} - ubah peminjaman milik sendiri
    public function update(UpdateLoanRequest $request, string $id): JsonResponse
    {
        $loan = $this->findOwnedLoan($request, $id);
        $loan->update($request->validated());

        return response()->json($loan);
    }

    // DELETE /api/loans/{id} - hapus peminjaman milik sendiri
    public function destroy(Request $request, string $id): JsonResponse
    {
        $this->findOwnedLoan($request, $id)->delete();

        return response()->json(['message' => 'Peminjaman berhasil dihapus']);
    }

    // Mencari peminjaman, jika tidak ada kirim 404
    private function findLoan(string $id): Loan
    {
        $loan = Loan::find($id);

        if (! $loan) {
            abort(404, 'Peminjaman tidak ditemukan');
        }

        return $loan;
    }

    // Hanya pemilik peminjaman yang boleh lanjut
    private function findOwnedLoan(Request $request, string $id): Loan
    {
        $loan = $this->findLoan($id);

        if ($loan->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah peminjaman ini');
        }

        return $loan;
    }
}
