@extends('layouts.app')

@section('title', 'Write a Review')

@section('content')
    <div class="sh-actions" style="justify-content:space-between;align-items:center;">
        <div>
            <h1 class="sh-step-title">✍️ Write a Review</h1>
            <p class="sh-step-subtitle">Share your experience with {{ $product->name }}</p>
        </div>
    </div>

    <div class="sh-card" style="margin-top:30px;max-width:700px;">
        <div style="margin-bottom:30px;">
            <h3 style="margin:0 0 8px 0;font-size:20px;color:#1f2937;">{{ $product->name }}</h3>
            <p style="color:#6b7280;margin:0;">{{ $product->category->name }}</p>
        </div>

        <form method="POST" action="{{ route('reviews.store', $product) }}" style="display:flex;flex-direction:column;gap:24px;">
            @csrf

            {{-- Rating --}}
            <div class="sh-form-group">
                <label class="sh-label">Your Rating <span style="color:red;">*</span></label>
                <div class="rating-input" style="display:flex;gap:8px;font-size:32px;">
                    <input type="radio" name="rating" value="1" id="star1" required style="display:none;">
                    <label for="star1" class="star-label" data-rating="1">⭐</label>
                    
                    <input type="radio" name="rating" value="2" id="star2" style="display:none;">
                    <label for="star2" class="star-label" data-rating="2">⭐</label>
                    
                    <input type="radio" name="rating" value="3" id="star3" style="display:none;">
                    <label for="star3" class="star-label" data-rating="3">⭐</label>
                    
                    <input type="radio" name="rating" value="4" id="star4" style="display:none;">
                    <label for="star4" class="star-label" data-rating="4">⭐</label>
                    
                    <input type="radio" name="rating" value="5" id="star5" style="display:none;">
                    <label for="star5" class="star-label" data-rating="5">⭐</label>
                </div>
                <p class="sh-muted" style="font-size:12px;margin-top:4px;">Click to select your rating (1-5 stars)</p>
                @error('rating')
                    <p style="color:#ef4444;font-size:13px;margin-top:4px;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Comment --}}
            <div class="sh-form-group">
                <label class="sh-label">Your Review (Optional)</label>
                <textarea name="comment" class="sh-input" rows="6" placeholder="Tell us about your experience...">{{ old('comment') }}</textarea>
                <p class="sh-muted" style="font-size:12px;margin-top:4px;">Maximum 1000 characters</p>
                @error('comment')
                    <p style="color:#ef4444;font-size:13px;margin-top:4px;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit Buttons --}}
            <div class="sh-actions" style="justify-content:flex-end;gap:12px;">
                <a href="{{ route('products.show', $product) }}" class="sh-btn sh-btn-secondary">Cancel</a>
                <button type="submit" class="sh-btn sh-btn-primary">Submit Review</button>
            </div>
        </form>
    </div>

    <style>
        .star-label {
            cursor: pointer;
            opacity: 0.3;
            transition: opacity 0.2s, transform 0.2s;
            user-select: none;
        }
        .star-label:hover {
            transform: scale(1.2);
        }
        .star-label.active {
            opacity: 1;
        }
        input[type="radio"]:checked + .star-label {
            opacity: 1;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const stars = document.querySelectorAll('.star-label');
            
            stars.forEach((star, index) => {
                star.addEventListener('click', function() {
                    const rating = this.dataset.rating;
                    
                    // Update visual state
                    stars.forEach((s, i) => {
                        if (i < rating) {
                            s.classList.add('active');
                        } else {
                            s.classList.remove('active');
                        }
                    });
                });
                
                // Show preview on hover
                star.addEventListener('mouseenter', function() {
                    const rating = this.dataset.rating;
                    stars.forEach((s, i) => {
                        if (i < rating) {
                            s.style.opacity = '1';
                        } else {
                            s.style.opacity = '0.3';
                        }
                    });
                });
            });
            
            // Reset to selected on mouse leave
            document.querySelector('.rating-input').addEventListener('mouseleave', function() {
                const selectedRating = document.querySelector('input[name="rating"]:checked');
                if (selectedRating) {
                    const rating = selectedRating.value;
                    stars.forEach((s, i) => {
                        if (i < rating) {
                            s.style.opacity = '1';
                        } else {
                            s.style.opacity = '0.3';
                        }
                    });
                } else {
                    stars.forEach(s => s.style.opacity = '0.3');
                }
            });
        });
    </script>
@endsection
