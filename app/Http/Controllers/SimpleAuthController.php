<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class SimpleAuthController extends Controller
{
    public function login(Request $request)
    {
        // databaseden admini bul
        $admin = Admin::where('username', $request->username)->first();
        
        // şifre kontrolü
        if ($admin && Hash::check($request->password, $admin->password)) {
            // sessiona kaydet
            session(['is_admin_logged_in' => true]);
            session(['admin_id' => $admin->id]);
            session(['admin_name' => $admin->name]);
            
            return response()->json([
                'success' => true,
                'message' => 'Giriş başarılı!',
                'admin_name' => $admin->name
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Kullanıcı adı veya şifre hatalı!'
        ], 401);
    }
    
    public function logout(Request $request)
    {
        // sessionı temizle
        session()->forget(['is_admin_logged_in', 'admin_id', 'admin_name']);
        
        return response()->json([
            'success' => true,
            'message' => 'Çıkış başarılı!'
        ]);
    }
    
    public function checkAuth()
    {
        return response()->json([
            'is_logged_in' => session()->has('is_admin_logged_in'),
            'admin_name' => session('admin_name')
        ]);
    }
}