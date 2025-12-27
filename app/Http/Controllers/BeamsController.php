<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Pusher\PushNotifications\PushNotifications;
use Symfony\Component\Console\Input\Input;

class BeamsController extends Controller
{

    public function getBeamsToken(Request $request)
    {
        try {
            $beamsClient = new PushNotifications(array(
                "instanceId" => env('PUSHER_BEAMS_INSTANCE_ID'),
                "secretKey" => env('PUSHER_BEAMS_SECRET_KEY'),
            ));
        } catch (\Exception $e) {
            return response('Beams client initialization error', 500);
        }

        $userID = $request->user()->id; // If you use a different auth system, do your checks here
        $userIDInQueryParam = $request->query('user_id');

        if ($userID != $userIDInQueryParam) {
            return response('Inconsistent request', 401);
        } else {
            $beamsToken = $beamsClient->generateToken($userID);
            return response()->json($beamsToken);
        }
    }

}
