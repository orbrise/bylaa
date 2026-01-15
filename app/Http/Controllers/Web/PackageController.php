<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Package;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PackageController extends Controller
{
    /**
     * Display packages page with ad information.
     */
    public function index(Request $request): Response
    {
        $adId = $request->query('adId');
        $ad = null;
        if ($adId) {
            $ad = Ad::with(['category', 'images'])->find($adId);
        }

        // Get active packages ordered by position
        $packages = Package::where('active', true)
            ->orderBy('position', 'desc')
            ->orderBy('name')
            ->get();

        return Inertia::render('web/Packages', [
            'ad' => $ad,
            'packages' => $packages,
        ]);
    }
}
