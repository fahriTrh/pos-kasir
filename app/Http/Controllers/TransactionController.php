<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date', now()->toDateString());

        $transactions = Transaction::with('user')
            ->withCount('items')
            ->whereDate('created_at', $date)
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        $omzet = Transaction::whereDate('created_at', $date)->sum('total');

        return view('transactions.index', compact('transactions', 'omzet', 'date'));
    }

    public function receipt(Transaction $transaction)
    {
        $transaction->load(['items', 'user']);

        return view('transactions.receipt', compact('transaction'));
    }
}
