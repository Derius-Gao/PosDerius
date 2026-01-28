<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TransactionController extends Controller
{
    /**
     * Display the transaction page (cashier).
     */
    public function index()
    {
        $products = Product::where('stock', '>', 0)
            ->with('category')
            ->orderBy('name')
            ->get();
        
        return view('transactions.index', compact('products'));
    }

    /**
     * Store a new transaction.
     */
    public function store(StoreTransactionRequest $request)
    {
        DB::beginTransaction();
        
        try {
            // Generate transaction code
            $transactionCode = 'TRX-' . date('Ymd') . '-' . str_pad(
                Transaction::whereDate('transaction_date', today())->count() + 1,
                4,
                '0',
                STR_PAD_LEFT
            );

            // Calculate total
            $totalPrice = 0;
            $items = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                // Check stock
                if (!$product->isInStock($item['quantity'])) {
                    throw new \Exception("Stok produk {$product->name} tidak mencukupi.");
                }

                $price = $product->selling_price;
                $subtotal = $price * $item['quantity'];
                $totalPrice += $subtotal;

                $items[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];
            }

            // Check payment
            if ($request->payment_amount < $totalPrice) {
                throw new \Exception("Jumlah pembayaran tidak mencukupi.");
            }

            $changeAmount = $request->payment_amount - $totalPrice;

            // Create transaction
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'transaction_code' => $transactionCode,
                'total_price' => $totalPrice,
                'payment_amount' => $request->payment_amount,
                'change_amount' => $changeAmount,
                'transaction_date' => now(),
            ]);

            // Create transaction details and update stock
            foreach ($items as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Decrease stock
                $item['product']->decrement('stock', $item['quantity']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'transaction' => $transaction->load('transactionDetails.product'),
                'message' => 'Transaksi berhasil disimpan.',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Show transaction receipt.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['transactionDetails.product', 'user']);
        return view('transactions.receipt', compact('transaction'));
    }

    /**
     * Print transaction receipt.
     */
    public function print(Transaction $transaction)
    {
        $transaction->load(['transactionDetails.product', 'user']);
        return view('transactions.print', compact('transaction'));
    }

    /**
     * Print transaction receipt (80mm format).
     */
    public function print80mm(Transaction $transaction)
    {
        $transaction->load(['transactionDetails.product', 'user']);
        return view('transactions.print80mm', compact('transaction'));
    }

    /**
     * Get transaction history.
     */
    public function history(Request $request)
    {
        $query = Transaction::with('user');

        if ($request->has('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $transactions = $query->orderBy('transaction_date', 'desc')->paginate(20);
        $users = \App\Models\User::orderBy('name')->get();

        return view('transactions.history', compact('transactions', 'users'));
    }

    /**
     * Authorize deletion of cart item using Leader/Kepala Kasir credentials.
     */
    public function authorizeDeleteItem(Request $request)
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:4'],
        ]);

        // Cocokkan password terhadap salah satu akun Leader Kasir.
        // (Tanpa input email; cukup minta Leader memasukkan password akun mereka.)
        $leaders = User::where('role', 'leader_cashier')->get(['id', 'password']);
        $matched = $leaders->first(fn ($u) => Hash::check($validated['password'], $u->password));

        if (!$matched) {
            return response()->json([
                'success' => false,
                'message' => 'Password atau akun bukan Leader Kasir yang valid.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Otorisasi berhasil.',
        ]);
    }
}
