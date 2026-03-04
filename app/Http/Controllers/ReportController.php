<?php

namespace App\Http\Controllers;

use App\Models\BorrowTransaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'Dipinjam'); // Default to Dipinjam

        $borrowings = BorrowTransaction::with(['user', 'book'])
            ->where('status', $status)
            ->latest()
            ->paginate(15);

        return view('reports.index', compact('borrowings', 'status'));
    }
}
