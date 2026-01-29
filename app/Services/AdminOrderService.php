<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Package;
use App\Models\Subscription;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminOrderService
{
    /**
     * Get paginated orders for admin list with optional filters.
     */
    public function getOrdersList(Request $request): LengthAwarePaginator
    {
        $adPackageTypes = [\App\Models\OrderItem::TYPE_AD_PACKAGE_BATCH, \App\Models\OrderItem::TYPE_AD_PACKAGE_SELECTION];
        $query = Order::query()
            ->with(['user:id,name,email', 'orderPayments'])
            ->withCount('orderItems')
            ->withCount(['orderItems as ad_package_count' => fn ($q) => $q->whereIn('type', $adPackageTypes)])
            ->withCount(['orderItems as subscription_count' => fn ($q) => $q->where('type', \App\Models\OrderItem::TYPE_SUBSCRIPTION)])
            ->latest('id');

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('id', 'like', "%{$term}%")
                    ->orWhere('contact_email', 'like', "%{$term}%")
                    ->orWhere('contact_phone', 'like', "%{$term}%")
                    ->orWhereHas('user', function ($u) use ($term) {
                        $u->where('name', 'like', "%{$term}%")
                            ->orWhere('email', 'like', "%{$term}%");
                    });
            });
        }

        if ($request->filled('order_status')) {
            $query->where('order_status', (int) $request->order_status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', (int) $request->payment_status);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        return $query->paginate($request->integer('per_page', 15))->withQueryString();
    }

    /**
     * Get full order details for admin view (order, items, payments, user, address).
     */
    public function getOrderDetails(Order $order): array
    {
        $order->load([
            'user:id,name,email,company_name',
            'userAddress.country',
            'userAddress.state',
            'orderItems',
            'orderPayments',
        ]);

        $items = $order->orderItems->map(function ($item) {
            return [
                'id' => $item->id,
                'type' => $item->type,
                'title' => $item->title,
                'price' => (float) $item->price,
                'currency' => $item->currency,
                'package_names' => $this->getPackageNamesForOrderItem($item),
            ];
        })->toArray();

        $payments = $order->orderPayments->map(function ($payment) {
            return [
                'id' => $payment->id,
                'amount' => (float) $payment->amount,
                'payment_method' => $payment->payment_method,
                'status' => $payment->status,
                'reference' => $payment->reference,
            ];
        })->toArray();

        $address = null;
        if ($order->userAddress) {
            $addr = $order->userAddress;
            $address = [
                'street' => $addr->street,
                'postcode' => $addr->postcode,
                'city' => $addr->city,
                'emirate' => $addr->state?->name,
                'country' => $addr->country?->name,
            ];
        }

        return [
            'order' => [
                'id' => $order->id,
                'user_id' => $order->user_id,
                'order_status' => $order->order_status,
                'payment_status' => $order->payment_status,
                'payment_method' => $order->payment_method,
                'subtotal' => (float) $order->subtotal,
                'discount' => (float) $order->discount,
                'total' => (float) $order->total,
                'currency' => $order->currency,
                'contact_email' => $order->contact_email,
                'contact_phone' => $order->contact_phone,
                'created_at' => $order->created_at?->format('c'),
            ],
            'user' => $order->user ? [
                'id' => $order->user->id,
                'name' => $order->user->name,
                'email' => $order->user->email,
                'company_name' => $order->user->company_name,
            ] : null,
            'address' => $address,
            'items' => $items,
            'payments' => $payments,
        ];
    }

    /**
     * Get package names for an order item (for display in order details).
     *
     * @return array<int, string>
     */
    protected function getPackageNamesForOrderItem(OrderItem $item): array
    {
        if ($item->type === OrderItem::TYPE_AD_PACKAGE_SELECTION && is_array($item->selection)) {
            $ids = [];
            foreach ($item->selection['simple_packages'] ?? [] as $sp) {
                if (! empty($sp['package_id'])) {
                    $ids[] = $sp['package_id'];
                }
            }
            foreach ($item->selection['promotion_packages'] ?? [] as $id) {
                $ids[] = $id;
            }
            foreach ($item->selection['boost_packages'] ?? [] as $id) {
                $ids[] = $id;
            }
            if (empty($ids)) {
                return [];
            }
            return Package::whereIn('id', array_unique($ids))->pluck('title')->values()->all();
        }

        if ($item->type === OrderItem::TYPE_AD_PACKAGE_BATCH && $item->ad_package_batch_id) {
            $packageIds = DB::table('ad_package')
                ->where('batch_id', $item->ad_package_batch_id)
                ->pluck('package_id')
                ->unique()
                ->values()
                ->all();
            if (empty($packageIds)) {
                return [];
            }
            return Package::whereIn('id', $packageIds)->pluck('title')->values()->all();
        }

        if ($item->type === OrderItem::TYPE_SUBSCRIPTION && $item->subscription_id) {
            $sub = Subscription::find($item->subscription_id);
            return $sub ? [$sub->title] : [];
        }

        return [];
    }

    /**
     * Get order status label for display.
     */
    public static function orderStatusLabel(int $status): string
    {
        return match ($status) {
            Order::ORDER_STATUS_PENDING => 'Pending',
            Order::ORDER_STATUS_COMPLETE => 'Complete',
            default => 'Unknown',
        };
    }

    /**
     * Get payment status label for display.
     */
    public static function paymentStatusLabel(int $status): string
    {
        return match ($status) {
            Order::PAYMENT_STATUS_PENDING => 'Pending',
            Order::PAYMENT_STATUS_COMPLETE => 'Paid',
            default => 'Unknown',
        };
    }

    /**
     * Get payment method label for display (wallet, card, credit_card, debit_card).
     */
    public static function paymentMethodLabel(?string $method): string
    {
        return match ($method) {
            Order::PAYMENT_METHOD_WALLET => 'Wallet',
            Order::PAYMENT_METHOD_CARD => 'Card',
            'credit_card' => 'Credit card',
            'debit_card' => 'Debit card',
            default => $method ?? '—',
        };
    }
}
