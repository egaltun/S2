<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Complaint;

class ComplaintController extends Controller
{
    // tüm şikayetleri getir (herkese açık)
    public function index()
    {
        $complaints = Complaint::orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'complaints' => $complaints
        ]);
    }
    
    // yeni şikayet oluştur (herkese açık)
    public function store(Request $request)
    {
        $request->validate([
            'user_name' => 'required|string|max:100',
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'type' => 'required|in:complaint,suggestion'
        ]);
        
        $complaint = Complaint::create([
            'user_name' => $request->user_name,
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'status' => 'pending'
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Şikayetiniz başarıyla gönderildi!',
            'complaint' => $complaint
        ]);
    }
    
    // admin için tüm şikayetler (giriş gerekli)
    public function adminIndex()
    {
        if (!session('is_admin_logged_in')) {
            return response()->json([
                'success' => false,
                'message' => 'Yetkisiz erişim!'
            ], 401);
        }
        
        $complaints = Complaint::orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'complaints' => $complaints
        ]);
    }
    
    // durum güncelle (sadece admin)
    public function updateStatus(Request $request, $id)
    {
        if (!session('is_admin_logged_in')) {
            return response()->json([
                'success' => false,
                'message' => 'Yetkisiz erişim!'
            ], 401);
        }
        
        $request->validate([
            'status' => 'required|in:pending,read,resolved,rejected'
        ]);
        
        $complaint = Complaint::findOrFail($id);
        $complaint->update(['status' => $request->status]);
        
        return response()->json([
            'success' => true,
            'message' => 'Durum güncellendi!',
            'complaint' => $complaint
        ]);
    }
}