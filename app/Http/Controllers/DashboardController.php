<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Book;
use App\Models\User;
use App\Models\BorrowTransaction;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('admin') || $user->hasRole('pustakawan') || $user->hasRole('kepala_sekolah')) {
            $stats = [
                'total_books' => Book::sum('stock'),
                'total_members' => User::role(['siswa', 'guru'])->count(),
                'borrowed' => BorrowTransaction::where('status', 'Dipinjam')->count(),
                'overdue' => BorrowTransaction::where('status', 'Terlambat')->count(),
            ];

            $monthlyBorrowings = BorrowTransaction::selectRaw('MONTH(borrow_date) as month, count(*) as total')
                ->whereYear('borrow_date', date('Y'))
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();

            $chartData = array_fill(1, 12, 0);
            foreach($monthlyBorrowings as $month => $total) {
                $chartData[$month] = $total;
            }

            if ($user->hasRole('kepala_sekolah')) {
                return view('dashboard.kepsek', compact('stats', 'chartData'));
            }

            return view('dashboard.admin', compact('stats', 'chartData'));
        }

        $borrowings = BorrowTransaction::with('book')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $userStats = [
            'active_borrows' => $borrowings->where('status', 'Dipinjam')->count(),
            'pending_requests' => $borrowings->where('status', 'Menunggu Persetujuan')->count(),
            'total_fines' => $borrowings->sum('fine'),
            'total_history' => $borrowings->count(),
        ];

        return view('dashboard.user', compact('borrowings', 'userStats'));
    }
}
