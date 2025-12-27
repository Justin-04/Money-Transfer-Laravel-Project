<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    /**
     * Store a user rating.
     */
    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $userId = auth()->id();

        // OPTIONAL: Prevent user from rating multiple times
        $existing = Review::where('money_me_user_id', $userId)->first();
        if ($existing) {
            return back()->with('error', 'You have already submitted a rating.');
        }

        Review::create([
            'money_me_user_id' => $userId,
            'rating' => $request->rating,
            'review' => null, // no review text
        ]);

        return back()->with('success', 'Thank you for rating our service!');
    }
}
