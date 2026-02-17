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
        protected WalletService $walletService,
        protected \App\Services\ContentService $contentService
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

        $slug = current_page_slug();
        $pageContent = $slug ? $this->contentService->getPagesContentbySlug($slug) : null;

        return Inertia::render('web/accounts/MyWallet', [
            'wallet' => $wallet->load('user'),
            'transactions' => $transactions,
            'defaultCurrency' => default_currency(),
            'pageContent' => $pageContent,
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
            'payment_method' => ['required', 'in:whatsapp,card'],
            'reference_text' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $transferRequest = WalletTransferRequest::create([
                'wallet_id' => $wallet->id,
                'type' => WalletTransferRequest::TYPE_TOPUP,
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'reference_text' => $validated['reference_text'] ?? null,
                'status' => WalletTransferRequest::STATUS_PENDING,
            ]);

            // If WhatsApp, return redirect URL
            if ($validated['payment_method'] === 'whatsapp') {
                $whatsappNumber = \App\Helpers\SettingsHelper::get('whatsapp_number', '1234567890');
                // Remove any non-numeric characters from WhatsApp number
                $whatsappNumber = preg_replace('/[^0-9]/', '', $whatsappNumber);
                $message = urlencode("I want to top up {$validated['amount']} in my account {$user->email}");
                $whatsappUrl = "https://wa.me/{$whatsappNumber}?text={$message}";
                
                return response()->json([
                    'success' => true,
                    'message' => 'Topup request created. Redirecting to WhatsApp...',
                    'request' => $transferRequest,
                    'redirect_url' => $whatsappUrl,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Topup request submitted successfully. Payment method will be added later.',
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
