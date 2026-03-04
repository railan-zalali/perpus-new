<?php

namespace App\Http\Controllers;

use App\Models\BorrowTransaction;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Notifications\BorrowStatusUpdated;
use Illuminate\Support\Facades\Notification;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        // Update overdue statuses automatically before loading
        BorrowTransaction::where('status', 'Dipinjam')
            ->whereDate('due_date', '<', Carbon::today())
            ->update(['status' => 'Terlambat']);

        $search = $request->input('search');

        $borrowings = BorrowTransaction::with(['user', 'book'])
            ->when($search, function ($query, $search) {
                return $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })->orWhereHas('book', function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15);

        return view('borrowings.index', compact('borrowings', 'search'));
    }

    public function create()
    {
        $users = User::role(['siswa', 'guru'])->orderBy('name')->get();
        $books = Book::where('stock', '>', 0)->orderBy('title')->get();
        return view('borrowings.create', compact('users', 'books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'borrow_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:borrow_date',
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->stock <= 0) {
            return back()->with('error', 'Stok buku habis.');
        }

        BorrowTransaction::create([
            'user_id' => $request->user_id,
            'book_id' => $request->book_id,
            'borrow_date' => $request->borrow_date,
            'due_date' => $request->due_date,
            'status' => 'Dipinjam',
            'fine' => 0,
        ]);

        $book->decrement('stock');

        return redirect()->route('borrowings.index')->with('success', 'Transaksi peminjaman berhasil dicatat.');
    }

    public function returnBook(BorrowTransaction $borrowing)
    {
        if ($borrowing->status === 'Dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan sebelumnya.');
        }

        $now = Carbon::today();
        $dueDate = Carbon::parse($borrowing->due_date);
        
        $fine = 0;
        if ($now->greaterThan($dueDate)) {
            $daysLate = $now->diffInDays($dueDate);
            $fine = $daysLate * 1000; // Rp 1.000 per hari
        }

        $borrowing->update([
            'return_date' => $now,
            'status' => 'Dikembalikan',
            'fine' => $fine
        ]);

        $borrowing->book->increment('stock');

        $borrowing->user->notify(new BorrowStatusUpdated($borrowing, 'Buku Telah Dikembalikan', 'Terima kasih telah mengembalikan buku '.$borrowing->book->title.'. Denda: Rp '.number_format($fine, 0, ',', '.')));

        return redirect()->route('borrowings.index')->with('success', 'Buku berhasil dikembalikan. Denda: Rp ' . number_format($fine, 0, ',', '.'));
    }

    public function requestBorrow(Book $book)
    {
        if ($book->stock <= 0) {
            return back()->with('error', 'Stok buku sedang habis.');
        }

        $existing = BorrowTransaction::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['Menunggu Persetujuan', 'Dipinjam', 'Terlambat'])
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah meminjam atau sedang merequest buku ini.');
        }

        $borrowing = BorrowTransaction::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'borrow_date' => Carbon::today(),
            'due_date' => Carbon::today()->addDays(7), // Default 7 hari
            'status' => 'Menunggu Persetujuan',
            'fine' => 0,
        ]);

        // Notify Admins and Pustakawan
        $admins = User::role(['admin', 'pustakawan'])->get();
        Notification::send($admins, new BorrowStatusUpdated($borrowing, 'Request Buku Baru', auth()->user()->name.' me-request peminjaman buku '.$book->title));

        return back()->with('success', 'Request peminjaman berhasil dikirim. Menunggu persetujuan pustakawan.');
    }

    public function approve(BorrowTransaction $borrowing)
    {
        if ($borrowing->status !== 'Menunggu Persetujuan') {
            return back()->with('error', 'Status transaksi tidak valid.');
        }

        if ($borrowing->book->stock <= 0) {
            return back()->with('error', 'Stok buku habis. Tidak dapat menyetujui request.');
        }

        $borrowing->update([
            'status' => 'Dipinjam',
            'borrow_date' => Carbon::today(),
            'due_date' => Carbon::today()->addDays(7)
        ]);
        
        $borrowing->book->decrement('stock');

        $borrowing->user->notify(new BorrowStatusUpdated($borrowing, 'Request Disetujui', 'Peminjaman buku '.$borrowing->book->title.' telah disetujui. Silakan ambil buku di perpustakaan.'));

        return back()->with('success', 'Peminjaman disetujui.');
    }

    public function reject(BorrowTransaction $borrowing)
    {
        if ($borrowing->status !== 'Menunggu Persetujuan') {
            return back()->with('error', 'Status transaksi tidak valid.');
        }

        $borrowing->update([
            'status' => 'Ditolak'
        ]);

        $borrowing->user->notify(new BorrowStatusUpdated($borrowing, 'Request Ditolak', 'Maaf, request peminjaman buku '.$borrowing->book->title.' ditolak.'));

        return back()->with('success', 'Request peminjaman telah ditolak.');
    }
}
