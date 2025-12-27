<?php

namespace App\Http\Controllers;

use App\Models\IdCard;
use Illuminate\Http\Request;
use App\Services\IdCardParserService;
use Illuminate\Support\Facades\Auth;

class IdParserController extends Controller
{
    protected $parser;

    public function __construct(IdCardParserService $parser)
    {
        $this->parser = $parser;
    }

    public function parse(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:5120',
        ]);

        $path = $request->file('image')->store('idcards');

        $parsed = $this->parser->parse($path);

        return response()->json([
            'success' => true,
            'data' => $parsed,
        ]);
    }

    // function to store the image on the server
    public function upload(Request $request)
    {

        $validated = $request->validate([
            'id_number' => 'required|string',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'date_of_birth' => 'nullable|date',
            'expiry_date' => 'nullable|date',
            'gender' => 'nullable|string|max:1',
            'address' => 'nullable|string',
            'ocr_image' => 'nullable|image|max:5120',
        ]);

        // Initialize path variable
        $path = null;

        // Create a truly unique, safe filename for the image and then store it to private disk
        if($request->hasFile('ocr_image')){
            $uniqueName = time() . '_' . uniqid() . '.' . $request->file('ocr_image')->getClientOriginalExtension();
            $path = $request->file('ocr_image')->storeAs('private/id-cards', $uniqueName);
        }

        // get the currently signed-in user and use his id as an FK value
        $user = auth()->user(); // same as Auth::user();

        // Save to the database
        $idCard = IdCard::create([
            'id_number' => $validated['id_number'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'expiry_date' => $validated['expiry_date'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'address' => $validated['address'] ?? null,
            'image_path' => $path ?? null,
            'money_me_user_id' => $user->id,
        ]);

        // Redirect based on role
        return match ($user->role) {
            'agent' => redirect()->route('agent.agent_dashboard'),
            'user' => redirect()->route('user.user_dashboard'),
            default => redirect()->route('login'),
        };
    }


}

