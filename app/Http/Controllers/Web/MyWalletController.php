<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\WalletTransferRequest;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class MyWalletController extends Controller
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    /**
     * Display the wallet page.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        
        // Get or create wallet
        $wallet = $user->wallet;
        if (!$wallet) {
            $wallet = $this->walletService->createWallet($user->id);
        }

        // Get transaction history if requested
        $transactions = null;
        if ($request->has('tab') && $request->tab === 'history') {
            $perPage = $request->query('per_page', 15);
            $transactions = $this->walletService->getTransactions($wallet->id, (int)$perPage);
        }

        return Inertia::render('web/accounts/MyWallet', [
            'wallet' => $wallet->load('user'),
            'transactions' => $transactions,
            'defaultCurrency' => default_currency(),
        ]);
    }

    /**
     * Create a wallet topup request.
     */
    public function createTopupRequest(Request $request)
    {
        $user = $request->user();
        
        // Get or create wallet
        $wallet = $user->wallet;
        if (!$wallet) {
            $wallet = $this->walletService->createWallet($user->id);
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'slip_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'reference_text' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $slipImagePath = null;
            if ($request->hasFile('slip_image')) {
                $slipImagePath = $request->file('slip_image')->store('wallet-slips', 'public');
            }

            $transferRequest = WalletTransferRequest::create([
                'wallet_id' => $wallet->id,
                'type' => WalletTransferRequest::TYPE_TOPUP,
                'amount' => $validated['amount'],
                'slip_image' => $slipImagePath,
                'reference_text' => $validated['reference_text'] ?? null,
                'status' => WalletTransferRequest::STATUS_PENDING,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Topup request submitted successfully. It will be reviewed by admin.',
                'request' => $transferRequest,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit topup request: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get wallet transaction history.
     */
    public function getTransactions(Request $request)
    {
        $user = $request->user();
        
        $wallet = $user->wallet;
        if (!$wallet) {
            return response()->json([
                'success' => false,
                'message' => 'Wallet not found',
            ], 404);
        }

        $perPage = $request->query('per_page', 15);
        $transactions = $this->walletService->getTransactions($wallet->id, (int)$perPage);

        return response()->json([
            'success' => true,
            'transactions' => $transactions,
        ]);
    }

    /**
     * Get wallet topup requests.
     */
    public function getTopupRequests(Request $request)
    {
        $user = $request->user();
        
        $wallet = $user->wallet;
        if (!$wallet) {
            return response()->json([
                'success' => false,
                'message' => 'Wallet not found',
            ], 404);
        }

        $perPage = $request->query('per_page', 15);
        $topupRequests = WalletTransferRequest::where('wallet_id', $wallet->id)
            ->orderBy('created_at', 'desc')
            ->paginate((int)$perPage);

        return response()->json([
            'success' => true,
            'requests' => $topupRequests,
        ]);
    }
}
