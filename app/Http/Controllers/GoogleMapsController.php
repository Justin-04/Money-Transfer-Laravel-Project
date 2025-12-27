<?php

namespace App\Http\Controllers;

use App\Models\AgentLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class GoogleMapsController extends Controller
{
    public function agentMaps(){
          $user_id = auth()->user()->id;

           $data = AgentLocation::where('money_me_user_id', $user_id)->first();
            return view('maps.agentmaps', compact('data'));
    }
    public function usersMaps(){

          $data = DB::table('agent_locations')
          ->join('money_me_users', 'agent_locations.money_me_user_id', '=', 'money_me_users.id')
          ->join('agents', 'money_me_users.id', '=', 'agents.money_me_user_id')->select(

            'agent_locations.latitude',
            'agent_locations.longitude',
            'money_me_users.first_name',
            'money_me_users.last_name',
            'money_me_users.email',
            'agents.commission_rate',
            'agents.location'
        )
        ->get();

        return view('maps.usermaps',compact('data'));



    }
    public function saveLocation(Request $request){

    $user_id = auth()->user()->id;
    $existing = AgentLocation::where('money_me_user_id', $user_id)->first();

    if(!$existing){
            AgentLocation::create([
            'money_me_user_id'=> $user_id,
            'longitude'=>$request->longitude,
            'latitude'=>$request->latitude
        ]);

    }
    else{
            $existing->longitude=$request->longitude;
            $existing->latitude=$request->latitude;
            $existing->save();
    }
         return redirect()->back();
    }
}
