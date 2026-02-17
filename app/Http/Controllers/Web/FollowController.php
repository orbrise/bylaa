<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class FollowController extends Controller
{
    public function __construct(
        protected \App\Services\ContentService $contentService
    ) {}

    public function followPage(): Response
    {
        $user = Auth::user();
        $following = $user->following()
            ->withCount('followers')
            ->orderBy('user_follows.created_at', 'desc')
            ->get()
            ->map(fn (User $u) => [
                'id' => (string) $u->id,
                'name' => $u->name,
                'profile_image' => $u->profile_image,
                'profile_image_url' => $u->profile_image_url,
                'followers_count' => $u->followers_count,
                'registered_at' => $u->created_at?->format('d/m/y'),
            ]);
        $followers = $user->followers()
            ->withCount('followers')
            ->orderBy('user_follows.created_at', 'desc')
            ->get()
            ->map(fn (User $u) => [
                'id' => (string) $u->id,
                'name' => $u->name,
                'profile_image' => $u->profile_image,
                'profile_image_url' => $u->profile_image_url,
                'followers_count' => $u->followers_count,
                'registered_at' => $u->created_at?->format('d/m/y'),
            ]);
        $slug = current_page_slug();
        $pageContent = $slug ? $this->contentService->getPagesContentbySlug($slug) : null;

        return Inertia::render('web/accounts/MyFollow', [
            'following' => $following,
            'followers' => $followers,
            'pageContent' => $pageContent,
        ]);
    }

    public function follow(User $user): JsonResponse
    {
        $current = Auth::user();
        if ($current->id === $user->id) {
            return response()->json(['success' => false, 'message' => 'You cannot follow yourself.'], 422);
        }
        if ($current->following()->where('users.id', $user->id)->exists()) {
            return response()->json([
                'success' => true,
                'is_following' => true,
                'followers_count' => $user->followers()->count(),
            ]);
        }
        $current->following()->attach($user->id);
        return response()->json([
            'success' => true,
            'is_following' => true,
            'followers_count' => $user->followers()->count(),
        ]);
    }

    public function unfollow(User $user): JsonResponse
    {
        Auth::user()->following()->detach($user->id);
        return response()->json([
            'success' => true,
            'is_following' => false,
            'followers_count' => $user->followers()->count(),
        ]);
    }
}
