<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    // Список новостей (главная страница)
    public function index()
    {
        // Получаем новости с автором
        $query = News::with('author')
                    ->orderBy('created_at', 'desc');
        
        // Если пользователь не админ - показываем только опубликованные
        if (!Auth::check() || !Auth::user()->is_admin) {
            $query->where('is_published', true)
                  ->where(function($q) {
                      $q->whereNull('published_at')
                        ->orWhere('published_at', '<=', now());
                  });
        }
        
        // Пагинация по 12 новостей на странице
        $news = $query->paginate(12);
        
        return view('news', compact('news'));
    }

    // Получить новость по ID для модального окна
    public function getById($id)
    {
        try {
            $news = News::with('author')->findOrFail($id);
            
            // Проверяем доступ для неадминов
            if (!Auth::check() || !Auth::user()->is_admin) {
                if (!$news->is_published || 
                    ($news->published_at && $news->published_at > now())) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Новость недоступна'
                    ], 403);
                }
            }
            
            return response()->json([
                'success' => true,
                'news' => $news
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Новость не найдена'
            ], 404);
        }
    }

    // Увеличить счетчик просмотров
    public function incrementViews($id)
    {
        try {
            $news = News::findOrFail($id);
            $news->increment('views');
            
            return response()->json([
                'success' => true,
                'views' => $news->views
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка'
            ], 500);
        }
    }

    // Создать новость (только для админа)
    public function store(Request $request)
    {
        // Проверяем, что пользователь админ
        if (!Auth::check() || !Auth::user()->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Доступ запрещен. Требуются права администратора'
            ], 403);
        }
        
        // Простая валидация
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'is_published' => 'boolean'
        ]);
        
        try {
            // Обработка изображения
            $imagePath = null;
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $imagePath = $file->storeAs('news', $fileName, 'public');
            }
            
            // Создаем новость
            $news = new News();
            $news->title = $request->title;
            $news->slug = Str::slug($request->title) . '-' . Str::random(6);
            $news->content = $request->content;
            $news->excerpt = $request->excerpt ?? null;
            $news->image = $imagePath;
            $news->author_id = Auth::id();
            $news->is_published = $request->boolean('is_published', false);
            
            // Устанавливаем дату публикации если новость опубликована
            if ($news->is_published && !$news->published_at) {
                $news->published_at = now();
            }
            
            $news->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Новость успешно создана',
                'news' => $news
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при создании новости: ' . $e->getMessage()
            ], 500);
        }
    }

    // Обновить новость (только для админа)
    public function update(Request $request, $id)
    {
        // Проверяем, что пользователь админ
        if (!Auth::check() || !Auth::user()->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Доступ запрещен. Требуются права администратора'
            ], 403);
        }
        
        try {
            $news = News::findOrFail($id);
            
            // Простая валидация
            $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'required|string',
                'excerpt' => 'nullable|string|max:500',
                'is_published' => 'boolean'
            ]);
            
            // Обработка изображения
            if ($request->hasFile('image')) {
                // Удаляем старое изображение
                if ($news->image && Storage::disk('public')->exists($news->image)) {
                    Storage::disk('public')->delete($news->image);
                }
                
                $file = $request->file('image');
                $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $news->image = $file->storeAs('news', $fileName, 'public');
            }
            
            // Обновляем данные
            $news->title = $request->title;
            $news->content = $request->content;
            $news->excerpt = $request->excerpt ?? null;
            
            // Обновляем статус публикации
            $oldStatus = $news->is_published;
            $news->is_published = $request->boolean('is_published', false);
            
            // Обновляем дату публикации если статус изменился
            if ($news->is_published && !$oldStatus && !$news->published_at) {
                $news->published_at = now();
            } elseif (!$news->is_published && $oldStatus) {
                $news->published_at = null;
            }
            
            $news->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Новость успешно обновлена',
                'news' => $news
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при обновлении новости: ' . $e->getMessage()
            ], 500);
        }
    }

    // Удалить новость (только для админа)
    public function destroy($id)
{
    if (!Auth::check() || !Auth::user()->is_admin) {
        return response()->json([
            'success' => false,
            'message' => 'Доступ запрещен. Требуются права администратора'
        ], 403);
    }
    
    try {
        $news = News::findOrFail($id);
        
        // Удаляем изображение если есть
        if ($news->image && Storage::disk('public')->exists($news->image)) {
            Storage::disk('public')->delete($news->image);
        }
        
        // forceDelete() для физического удаления даже если есть SoftDeletes
        $news->forceDelete();  // ← Изменить с delete() на forceDelete()
        
        return response()->json([
            'success' => true,
            'message' => 'Новость удалена'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Ошибка при удалении новости'
        ], 500);
    }
}

    // Переключить статус публикации (только для админа)
    public function togglePublish($id)
    {
        // Проверяем, что пользователь админ
        if (!Auth::check() || !Auth::user()->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Доступ запрещен. Требуются права администратора'
            ], 403);
        }
        
        try {
            $news = News::findOrFail($id);
            
            // Меняем статус
            $news->is_published = !$news->is_published;
            
            // Устанавливаем/снимаем дату публикации
            if ($news->is_published && !$news->published_at) {
                $news->published_at = now();
            } elseif (!$news->is_published) {
                $news->published_at = null;
            }
            
            $news->save();
            
            return response()->json([
                'success' => true,
                'message' => $news->is_published ? 'Новость опубликована' : 'Новость снята с публикации',
                'news' => $news
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при изменении статуса'
            ], 500);
        }
    }
}