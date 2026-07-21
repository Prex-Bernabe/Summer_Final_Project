<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Show the review submission form for a product.
     */
    public function create(Product $product)
    {
        // Check if user already reviewed this product
        $existingReview = Review::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if ($existingReview) {
            return redirect()->route('products.show', $product)
                ->with('error', 'You have already reviewed this product.');
        }

        return view('reviews.create', compact('product'));
    }

    /**
     * Store a new review.
     */
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'booking_id' => 'nullable|exists:sales_submissions,id',
        ]);

        // Check if user already reviewed this product
        $existingReview = Review::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if ($existingReview) {
            return redirect()->route('products.show', $product)
                ->with('error', 'You have already reviewed this product.');
        }

        Review::create([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'booking_id' => $validated['booking_id'] ?? null,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'is_approved' => false, // Requires admin approval
        ]);

        return redirect()->route('products.show', $product)
            ->with('success', 'Thank you for your review! It will be published after admin approval.');
    }

    /**
     * Admin: List all reviews for moderation.
     */
    public function adminIndex(Request $request)
    {
        $filter = $request->get('filter', 'pending');

        $query = Review::with(['user', 'product'])
            ->latest();

        if ($filter === 'pending') {
            $query->where('is_approved', false);
        } elseif ($filter === 'approved') {
            $query->where('is_approved', true);
        }

        $reviews = $query->paginate(20);
        $pendingCount = Review::where('is_approved', false)->count();

        return view('admin.reviews.index', compact('reviews', 'filter', 'pendingCount'));
    }

    /**
     * Admin: Approve a review.
     */
    public function approve(Review $review)
    {
        $review->update([
            'is_approved' => true,
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        return redirect()->back()
            ->with('success', 'Review approved successfully.');
    }

    /**
     * Admin: Reject/delete a review.
     */
    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()->back()
            ->with('success', 'Review deleted successfully.');
    }
}

