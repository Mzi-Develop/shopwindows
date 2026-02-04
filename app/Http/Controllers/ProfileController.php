<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        // Если есть файл аватара
        if ($request->hasFile('avatar')) {
            return $this->updateAvatar($request);
        }
        
        // Обновление профиля без аватара
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'city' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'theme_mode' => ['nullable', 'in:light,dark,auto'],
            'bg_color' => ['nullable', 'string', 'regex:/^#[0-9A-F]{6}$/i'],
            'text_color' => ['nullable', 'string', 'regex:/^#[0-9A-F]{6}$/i'],
            'accent_color' => ['nullable', 'string', 'regex:/^#[0-9A-F]{6}$/i'],
            'font_family' => ['nullable', 'string'],
            'border_radius' => ['nullable', 'string'],
        ]);

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Профиль успешно обновлен!',
            'user' => $user->fresh()
        ]);
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $user = Auth::user();
        
        // Создаем директорию для кастомных аватаров если не существует
        $customAvatarsPath = public_path('images/customavatars');
        if (!File::exists($customAvatarsPath)) {
            File::makeDirectory($customAvatarsPath, 0755, true, true);
        }
        
        // Удаляем старый аватар если он кастомный (не начинается с "avatar")
        if ($user->avatar && !str_starts_with($user->avatar, 'avatar')) {
            $oldPath = public_path('images/customavatars/' . $user->avatar);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }
        
        // Сохраняем новый аватар
        $filename = time() . '_' . $user->id . '.' . $request->file('avatar')->getClientOriginalExtension();
        $request->file('avatar')->move($customAvatarsPath, $filename);
        
        // Обновляем запись пользователя
        $user->avatar = $filename;
        $user->avatar_updated_at = now();
        $user->save();
        
        return response()->json([
            'success' => true,
            'avatar_name' => $filename,
            'avatar_url' => asset('images/customavatars/' . $filename),
            'message' => 'Аватар успешно обновлен'
        ]);
    }

public function selectAvatar(Request $request)
{
    $request->validate([
        'avatar_name' => ['required', 'string', 'max:255'],
    ]);

    $user = Auth::user();
    $avatarName = $request->input('avatar_name');
    
    // Проверяем, существует ли выбранный аватар
    $avatarPath = public_path('images/avatars/' . $avatarName);
    
    if (!File::exists($avatarPath)) {
        return response()->json([
            'success' => false,
            'message' => 'Выбранный аватар не найден'
        ], 404);
    }
    
    // Обновляем запись пользователя
    $user->avatar = $avatarName;
    $user->avatar_updated_at = now();
    $user->save();
    
    return response()->json([
        'success' => true,
        'avatar_name' => $avatarName,
        'avatar_url' => asset('images/avatars/' . $avatarName),
        'message' => 'Аватар успешно изменен'
    ]);
}
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();
        
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Текущий пароль неверен'
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Пароль успешно изменен!'
        ]);
    }
    
    public function removeAvatar()
    {
        $user = Auth::user();
        
        if ($user->avatar) {
            // Удаляем файл аватара только если он кастомный
            if (!str_starts_with($user->avatar, 'avatar')) {
                $avatarPath = public_path('images/customavatars/' . $user->avatar);
                if (File::exists($avatarPath)) {
                    File::delete($avatarPath);
                }
            }
            
            // Обновляем запись в БД
            $user->update([
                'avatar' => null,
                'avatar_updated_at' => now(),
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Аватар успешно удален!'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Аватар не найден'
        ], 404);
    }
}