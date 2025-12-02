<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'business_id' => 'required|exists:businesses,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $userId = Auth::id();

        // Check if user already reviewed this business
        $existingReview = Review::where('user_id', $userId)
            ->where('business_id', $request->business_id)
            ->first();

        if ($existingReview) {
            // Update existing review
            $existingReview->update([
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);

            $review = $existingReview;
            $message = 'Review updated successfully!';
        } else {
            // Create a new one
            $review = Review::create([
                'user_id' => $userId,
                'business_id' => $request->business_id,
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);

            $message = 'Review posted successfully!';
        }

        // Handle AJAX response (for real-time updates)
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'review' => $review->load('user'),
            ]);
        }

        return back()->with('success', $message);
    }

    public function update(Request $request, Review $review)
    {
    
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);
    
        $review->update([
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);
    
        return redirect()->back()->with('success', 'Review updated successfully!');
    }
    
}
