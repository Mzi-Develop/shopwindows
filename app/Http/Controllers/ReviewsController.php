<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewsController extends Controller
{
    public function index()
{
    $query = Review::with(['user', 'replies.user'])
        ->whereNull('parent_id')
        ->orderBy('created_at', 'desc');

    if (!auth()->check()) {
        $query->where('is_approved', true);
    } elseif (!auth()->user()->is_admin) {
        $query->where(function($q) {
            $q->where('is_approved', true)
              ->orWhere('user_id', auth()->id());
        });
    }

    $reviews = $query->paginate(10);
    
    // РАСЧЕТ СРЕДНЕЙ ОЦЕНКИ
    $averageRating = 0;
    $approvedReviews = Review::whereNull('parent_id')
        ->where('is_approved', true)
        ->get();
    
    if ($approvedReviews->count() > 0) {
        $totalRating = $approvedReviews->sum('rating');
        $averageRating = $totalRating / $approvedReviews->count();
        // Округляем до 1 знака после запятой
        $averageRating = round($averageRating, 1);
    }
    $ratingStats = [];
for ($i = 1; $i <= 5; $i++) {
    $ratingStats[$i] = Review::whereNull('parent_id')
        ->where('is_approved', true)
        ->where('rating', $i)
        ->count();
}
    
return view('reviews', compact('reviews', 'averageRating', 'ratingStats'));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string|min:10|max:1000',
            'rating' => 'required|integer|min:1|max:5',
            'parent_id' => 'nullable|exists:reviews,id'
        ]);

        try {
            $isAdmin = auth()->user()->is_admin;
            
            $review = Review::create([
                'user_id' => auth()->id(),
                'content' => $validated['content'],
                'rating' => $validated['rating'],
                'parent_id' => $validated['parent_id'] ?? null,
                'is_approved' => $isAdmin,
                'likes_count' => 0,
                'dislikes_count' => 0,
            ]);

            return response()->json([
                'success' => true,
                'message' => $isAdmin 
                    ? 'Отзыв успешно опубликован!' 
                    : 'Отзыв успешно добавлен и будет опубликован после проверки!',
                'review' => $review
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при добавлении отзыва: ' . $e->getMessage()
            ], 500);
        }
    }

    public function like(Review $review)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Требуется авторизация'], 401);
        }

        $userId = Auth::id();
        
        // Удаляем дизлайк если есть
        if (in_array($userId, $review->dislikes)) {
            $dislikes = array_values(array_diff($review->dislikes, [$userId]));
            $review->dislikes = $dislikes;
            $review->dislikes_count = count($dislikes);
        }
        
        // Добавляем или удаляем лайк
        $likes = $review->likes;
        if (!in_array($userId, $likes)) {
            $likes[] = $userId;
            $review->likes = $likes;
            $review->likes_count = count($likes);
            $added = true;
        } else {
            $likes = array_values(array_diff($likes, [$userId]));
            $review->likes = $likes;
            $review->likes_count = count($likes);
            $added = false;
        }
        
        $review->save();

        return response()->json([
            'success' => true,
            'added' => $added,
            'likes' => $review->likes_count,
            'dislikes' => $review->dislikes_count,
            'hasLiked' => in_array($userId, $review->fresh()->likes),
            'hasDisliked' => in_array($userId, $review->fresh()->dislikes)
        ]);
    }

    public function dislike(Review $review)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Требуется авторизация'], 401);
        }

        $userId = Auth::id();
        
        // Удаляем лайк если есть
        if (in_array($userId, $review->likes)) {
            $likes = array_values(array_diff($review->likes, [$userId]));
            $review->likes = $likes;
            $review->likes_count = count($likes);
        }
        
        // Добавляем или удаляем дизлайк
        $dislikes = $review->dislikes;
        if (!in_array($userId, $dislikes)) {
            $dislikes[] = $userId;
            $review->dislikes = $dislikes;
            $review->dislikes_count = count($dislikes);
            $added = true;
        } else {
            $dislikes = array_values(array_diff($dislikes, [$userId]));
            $review->dislikes = $dislikes;
            $review->dislikes_count = count($dislikes);
            $added = false;
        }
        
        $review->save();

        return response()->json([
            'success' => true,
            'added' => $added,
            'likes' => $review->likes_count,
            'dislikes' => $review->dislikes_count,
            'hasLiked' => in_array($userId, $review->fresh()->likes),
            'hasDisliked' => in_array($userId, $review->fresh()->dislikes)
        ]);
    }

    public function destroy(Review $review)
    {
        if (!Auth::user()->is_admin && Auth::id() != $review->user_id) {
            return response()->json(['success' => false, 'message' => 'Доступ запрещен'], 403);
        }

        $review->delete();

        return response()->json(['success' => true, 'message' => 'Отзыв успешно удален!']);
    }

    public function approve(Review $review)
    {
        if (!Auth::user()->is_admin) {
            return response()->json(['success' => false, 'message' => 'Доступ запрещен'], 403);
        }

        $review->update(['is_approved' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Отзыв одобрен'
        ]);
    }

    public function getReplies(Review $review)
    {
        $replies = $review->replies()
            ->approved()
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'replies' => $replies
        ]);
    }

    public function removeReaction(Review $review)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Требуется авторизация'], 401);
        }

        $userId = Auth::id();
        $likes = $review->likes;
        $dislikes = $review->dislikes;
        
        $changed = false;
        
        if (in_array($userId, $likes)) {
            $likes = array_values(array_diff($likes, [$userId]));
            $review->likes = $likes;
            $review->likes_count = count($likes);
            $changed = true;
        }
        
        if (in_array($userId, $dislikes)) {
            $dislikes = array_values(array_diff($dislikes, [$userId]));
            $review->dislikes = $dislikes;
            $review->dislikes_count = count($dislikes);
            $changed = true;
        }
        
        if ($changed) {
            $review->save();
        }

        return response()->json([
            'success' => true,
            'likes' => $review->likes_count,
            'dislikes' => $review->dislikes_count,
            'hasLiked' => false,
            'hasDisliked' => false
        ]);
    }
}