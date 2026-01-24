<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\WalletTransferRequest;
use App\Services\AdminCustomerServices;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminWalletController extends Controller
{
    public function __construct(
        protected AdminCustomerServices $walletService
    ) {}

    /**
     * Display a listing of wallets.
     */
    public function index(Request $request): Response
    {
        $query = Wallet::with('user')
            ->when($request->search, function ($query, $search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->has('status') && $request->status !== '', function ($query) use ($request) {
                $query->where('status', $request->status);
            });

        $perPage = $request->query('per_page', 10);
        $allowedPerPage = [10, 20, 50, 100];
        if (!in_array((int)$perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $wallets = $query
            ->orderBy('created_at', 'desc')
            ->paginate((int)$perPage)
            ->withQueryString();

        return Inertia::render('admin/Wallets/Index', [
            'wallets' => $wallets,
            'filters' => $request->only(['search', 'status', 'per_page']),
            'defaultCurrency' => default_currency(),
        ]);
    }

    /**
     * Search users for autocomplete.
     */
    public function searchUsers(Request $request)
    {
        $search = $request->query('q', '');
        
        $users = User::where('email', 'like', "%{$search}%")
            ->orWhere('name', 'like', "%{$search}%")
            ->with('wallet')
            ->limit(10)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'wallet_id' => $user->wallet?->id,
                    'wallet_balance' => $user->wallet?->balance ?? 0,
                ];
            });

        return response()->json($users);
    }

    /**
     * Top up a wallet.
     */
    public function topup(Request $request)
    {
        $validated = $request->validate([
            'wallet_id' => ['required', 'exists:wallets,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        try {
            $transaction = $this->walletService->topup(
                $validated['wallet_id'],
                $validated['amount']
            );

            return response()->json([
                'success' => true,
                'message' => 'Wallet topped up successfully.',
                'transaction' => $transaction,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Transfer between wallets.
     */
    public function transfer(Request $request)
    {
        $validated = $request->validate([
            'from_wallet_id' => ['required', 'exists:wallets,id'],
            'to_wallet_id' => ['required', 'exists:wallets,id', 'different:from_wallet_id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        try {
            $result = $this->walletService->transfer(
                $validated['from_wallet_id'],
                $validated['to_wallet_id'],
                $validated['amount']
            );

            return response()->json([
                'success' => true,
                'message' => 'Transfer completed successfully.',
                'transactions' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get wallet by user ID.
     */
    public function getWalletByUserId(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $user = User::with('wallet')->findOrFail($validated['user_id']);

        if (!$user->wallet) {
            // Create wallet if it doesn't exist
            $wallet = $this->walletService->createWallet($user->id);
            $user->load('wallet');
        }

        $wallet = $user->wallet;
        // Load user relationship on wallet
        $wallet->load('user');

        return response()->json([
            'wallet' => $wallet,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    /**
     * Display transaction history for a wallet.
     */
    public function transactions(Request $request, Wallet $wallet): Response
    {
        $perPage = $request->query('per_page', 15);
        $allowedPerPage = [10, 20, 50, 100];
        if (!in_array((int)$perPage, $allowedPerPage)) {
            $perPage = 15;
        }

        $transactions = $this->walletService->getTransactions($wallet->id, (int)$perPage);

        return Inertia::render('admin/Wallets/Transactions', [
            'wallet' => $wallet->load('user'),
            'transactions' => $transactions,
            'filters' => $request->only(['per_page']),
            'defaultCurrency' => default_currency(),
        ]);
    }

    /**
     * Toggle wallet status.
     */
    public function toggleStatus(Request $request, Wallet $wallet)
    {
        $wallet->update([
            'status' => $wallet->status === 1 ? 0 : 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Wallet status updated successfully.',
            'wallet' => $wallet->fresh(),
        ]);
    }

    /**
     * Display a listing of transfer requests.
     */
    public function transferRequests(Request $request): Response
    {
        $query = WalletTransferRequest::with(['wallet.user'])
            ->when($request->search, function ($query, $search) {
                $query->whereHas('wallet.user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->has('status') && $request->status !== '', function ($query) use ($request) {
                $query->where('status', $request->status);
            });

        $perPage = $request->query('per_page', 10);
        $allowedPerPage = [10, 20, 50, 100];
        if (!in_array((int)$perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $requests = $query
            ->orderBy('created_at', 'desc')
            ->paginate((int)$perPage)
            ->withQueryString();

        return Inertia::render('admin/TransferRequests/Index', [
            'requests' => $requests,
            'filters' => $request->only(['search', 'status', 'per_page']),
            'defaultCurrency' => default_currency(),
        ]);
    }

    /**
     * Accept a transfer request.
     */
    public function acceptTransferRequest(Request $request, WalletTransferRequest $transferRequest)
    {
        try {
            $this->walletService->acceptTransferRequest($transferRequest->id);
            
            return response()->json([
                'success' => true,
                'message' => 'Transfer request accepted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Reject a transfer request.
     */
    public function rejectTransferRequest(Request $request, WalletTransferRequest $transferRequest)
    {
        try {
            $this->walletService->rejectTransferRequest($transferRequest->id);
            
            return response()->json([
                'success' => true,
                'message' => 'Transfer request rejected successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Display a listing of all wallet transactions.
     */
    public function allTransactions(Request $request): Response
    {
        $query = WalletTransaction::with(['wallet.user'])
            ->when($request->search, function ($query, $search) {
                $query->whereHas('wallet.user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->date_from, function ($query, $dateFrom) {
                $query->whereDate('created_at', '>=', $dateFrom);
            })
            ->when($request->date_to, function ($query, $dateTo) {
                $query->whereDate('created_at', '<=', $dateTo);
            });

        $perPage = $request->query('per_page', 15);
        $allowedPerPage = [10, 20, 50, 100];
        if (!in_array((int)$perPage, $allowedPerPage)) {
            $perPage = 15;
        }

        $transactions = $query
            ->orderBy('created_at', 'desc')
            ->paginate((int)$perPage)
            ->withQueryString();

        return Inertia::render('admin/WalletTransactions/Index', [
            'transactions' => $transactions,
            'filters' => $request->only(['search', 'date_from', 'date_to', 'per_page']),
            'defaultCurrency' => default_currency(),
        ]);
    }
}

