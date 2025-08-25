<?php

namespace App\Http\Controllers;

use App\Models\Tracking;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function track(Request $request, $id)
    {
        $ip = $request->ip();
        $linkId = $id;

        Tracking::create(['link_id' => $linkId, 'ip' => $ip]);

        return response()->json([
            'message' => 'Tracking information saved successfully',
            'linkId' => $linkId,
            'ip' => $ip,
        ]);
    }
}
