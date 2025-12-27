<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\TransferEvent;

class PusherController extends Controller
{
//    public function index()
//    {
//        return view('pusher.index');
//    }

    public function broadcast(Request $request)
    {
        broadcast(new TransferEvent($request->get('message')))->toOthers();

        return view('broadcast', ['message' => $request->get('message')]);
    }

//    public function receive(Request $request)
//    {
//        return view('receive', ['message' => $request->get('message')]);
//    }

}
