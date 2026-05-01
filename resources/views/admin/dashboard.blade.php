<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Şikayet Sistemi</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #f8f9fa;
            min-height: 100vh;
        }
        .navbar {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 0 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .nav-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }
        .nav-brand {
            font-size: 1.5em;
            font-weight: bold;
        }
        .nav-user {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .logout-btn:hover {
            background: #c0392b;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            border-left: 4px solid #3498db;
        }
        .stat-card.pending { border-left-color: #e74c3c; }
        .stat-card.read { border-left-color: #3498db; }
        .stat-card.resolved { border-left-color: #27ae60; }
        .stat-card.rejected { border-left-color: #95a5a6; }
        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            color: #2c3e50;
        }
        .stat-label {
            color: #7f8c8d;
            font-size: 0.9em;
            margin-top: 5px;
        }
        
        .complaints-section {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 30px;
        }
        .section-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #ecf0f1;
            padding-bottom: 15px;
        }
        .section-title {
            font-size: 1.5em;
            color: #2c3e50;
        }
        .refresh-btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .refresh-btn:hover {
            background: #2980b9;
        }
        
        .complaints-list {
            display: grid;
            gap: 15px;
        }
        .complaint-item {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            transition: all 0.3s ease;
        }
        .complaint-item:hover {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        .complaint-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }
        .complaint-title {
            font-weight: bold;
            color: #2c3e50;
            font-size: 1.1em;
            margin-bottom: 5px;
        }
        .complaint-meta {
            display: flex;
            gap: 15px;
            font-size: 0.9em;
            color: #6c757d;
            flex-wrap: wrap;
        }
        .complaint-desc {
            color: #495057;
            line-height: 1.5;
            margin-bottom: 15px;
        }
        
        .status-selector {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }
        .status-option {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .status-option input[type="radio"] {
            display: none;
        }
        .status-option label {
            padding: 5px 12px;
            border: 2px solid #e9ecef;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.8em;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .status-option input[type="radio"]:checked + label {
            transform: scale(1.05);
        }
        .status-pending:checked + label { background: #ffeaa7; color: #e17055; border-color: #e17055; }
        .status-read:checked + label { background: #74b9ff; color: #0984e3; border-color: #0984e3; }
        .status-resolved:checked + label { background: #55efc4; color: #00b894; border-color: #00b894; }
        .status-rejected:checked + label { background: #fab1a0; color: #d63031; border-color: #d63031; }
        
        .update-btn {
            background: #27ae60;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9em;
            transition: background 0.3s ease;
        }
        .update-btn:hover {
            background: #219a52;
        }
        .update-btn:disabled {
            background: #bdc3c7;
            cursor: not-allowed;
        }
        
        .loading { 
            text-align: center; 
            padding: 40px; 
            color: #6c757d;
        }
        .error { 
            text-align: center; 
            padding: 20px; 
            color: #e74c3c;
            background: #fadbd8;
            border-radius: 8px;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-content">
            <div class="nav-brand">🏠 Admin Dashboard</div>
            <div class="nav-user">
                <span>Hoş geldin, <strong id="adminName">Yetkili</strong>!</span>
                <button class="logout-btn" onclick="logout()">🚪 Çıkış Yap</button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number" id="totalCount">0</div>
                <div class="stat-label">Toplam Şikayet</div>
            </div>
            <div class="stat-card pending">
                <div class="stat-number" id="pendingCount">0</div>
                <div class="stat-label">Beklemede</div>
            </div>
            <div class="stat-card read">
                <div class="stat-number" id="readCount">0</div>
                <div class="stat-label">Okundu</div>
            </div>
            <div class="stat-card resolved">
                <div class="stat-number" id="resolvedCount">0</div>
                <div class="stat-label">Çözüldü</div>
            </div>
        </div>

        <!-- Complaints Section -->
        <div class="complaints-section">
            <div class="section-header">
                <h2 class="section-title">📋 Tüm Şikayetler & Öneriler</h2>
                <button class="refresh-btn" onclick="loadComplaints()">🔄 Yenile</button>
            </div>

            <div id="alert" class="alert"></div>
            
            <div id="complaints-container">
                <div class="loading">Şikayetler yükleniyor...</div>
            </div>
        </div>
    </div>

    <script>
        let allComplaints = [];
        
        // sayfa yüklendiğinde çalışacak fonksiyonlar
        document.addEventListener('DOMContentLoaded', function() {
            loadComplaints();
            checkAuth();
        });

        // admin bilgilerini kontrol et
        async function checkAuth() {
            try {
                const response = await fetch('/check-auth');
                const result = await response.json();
                
                if (result.is_logged_in && result.admin_name) {
                    document.getElementById('adminName').textContent = result.admin_name;
                } else {
                    //giriş yapılmamışsa login sayfasına yönlendir
                    window.location.href = '/admin/login';
                }
            } catch (error) {
                console.error('Auth kontrol hatası:', error);
                window.location.href = '/admin/login';
            }
        }

        // şikayetleri yükle
        async function loadComplaints() {
            const container = document.getElementById('complaints-container');
            const refreshBtn = document.querySelector('.refresh-btn');
            
            refreshBtn.disabled = true;
            refreshBtn.textContent = 'Yükleniyor...';
            container.innerHTML = '<div class="loading">Şikayetler yükleniyor...</div>';
            
            try {
                const response = await fetch('/admin/complaints');
                const result = await response.json();
                
                if (result.success) {
                    allComplaints = result.complaints;
                    displayComplaints(allComplaints);
                    updateStats(allComplaints);
                } else {
                    throw new Error(result.message || 'Şikayetler yüklenemedi');
                }
            } catch (error) {
                container.innerHTML = `
                    <div class="error">
                        ❌ ${error.message}
                        <br><button onclick="loadComplaints()" style="margin-top: 10px;">Tekrar Dene</button>
                    </div>
                `;
            } finally {
                refreshBtn.disabled = false;
                refreshBtn.textContent = '🔄 Yenile';
            }
        }

        // şikayetleri listele
        function displayComplaints(complaints) {
            const container = document.getElementById('complaints-container');
            
            if (complaints.length === 0) {
                container.innerHTML = '<div class="empty-state">📭 Henüz şikayet bulunmamaktadır.</div>';
                return;
            }
            
            container.innerHTML = '';
            
            complaints.forEach(complaint => {
                const complaintEl = document.createElement('div');
                complaintEl.className = 'complaint-item';
                complaintEl.innerHTML = `
                    <div class="complaint-header">
                        <div>
                            <div class="complaint-title">${complaint.title}</div>
                            <div class="complaint-meta">
                                <span>👤 ${complaint.user_name}</span>
                                <span>📝 ${complaint.type === 'complaint' ? 'Şikayet' : 'Öneri'}</span>
                                <span>📅 ${new Date(complaint.created_at).toLocaleDateString('tr-TR')}</span>
                            </div>
                        </div>
                    </div>
                    <div class="complaint-desc">${complaint.description}</div>
                    <div class="complaint-meta">
                        <div class="status-selector">
                            <div class="status-option">
                                <input type="radio" id="status_pending_${complaint.id}" name="status_${complaint.id}" 
                                       value="pending" class="status-pending" ${complaint.status === 'pending' ? 'checked' : ''}>
                                <label for="status_pending_${complaint.id}">🔴 Beklemede</label>
                            </div>
                            <div class="status-option">
                                <input type="radio" id="status_read_${complaint.id}" name="status_${complaint.id}" 
                                       value="read" class="status-read" ${complaint.status === 'read' ? 'checked' : ''}>
                                <label for="status_read_${complaint.id}">🔵 Okundu</label>
                            </div>
                            <div class="status-option">
                                <input type="radio" id="status_resolved_${complaint.id}" name="status_${complaint.id}" 
                                       value="resolved" class="status-resolved" ${complaint.status === 'resolved' ? 'checked' : ''}>
                                <label for="status_resolved_${complaint.id}">🟢 Çözüldü</label>
                            </div>
                            <div class="status-option">
                                <input type="radio" id="status_rejected_${complaint.id}" name="status_${complaint.id}" 
                                       value="rejected" class="status-rejected" ${complaint.status === 'rejected' ? 'checked' : ''}>
                                <label for="status_rejected_${complaint.id}">⚫ Reddedildi</label>
                            </div>
                            <button class="update-btn" onclick="updateStatus(${complaint.id})" 
                                    id="btn_${complaint.id}">Güncelle</button>
                        </div>
                    </div>
                `;
                container.appendChild(complaintEl);
            });
        }

        // istatistikleri güncelle
        function updateStats(complaints) {
            const total = complaints.length;
            const pending = complaints.filter(c => c.status === 'pending').length;
            const read = complaints.filter(c => c.status === 'read').length;
            const resolved = complaints.filter(c => c.status === 'resolved').length;
            const rejected = complaints.filter(c => c.status === 'rejected').length;
            
            document.getElementById('totalCount').textContent = total;
            document.getElementById('pendingCount').textContent = pending;
            document.getElementById('readCount').textContent = read;
            document.getElementById('resolvedCount').textContent = resolved;
        }

        // durum güncelle
        async function updateStatus(complaintId) {
            const selectedStatus = document.querySelector(`input[name="status_${complaintId}"]:checked`).value;
            const updateBtn = document.getElementById(`btn_${complaintId}`);
            const alertDiv = document.getElementById('alert');
            
            updateBtn.disabled = true;
            updateBtn.textContent = 'Güncelleniyor...';
            alertDiv.style.display = 'none';
            
            try {
                const response = await fetch(`/admin/complaints/${complaintId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ status: selectedStatus })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alertDiv.className = 'alert alert-success';
                    alertDiv.innerHTML = `✅ ${result.message}`;
                    alertDiv.style.display = 'block';
                    
                    // listeyi yenile
                    setTimeout(loadComplaints, 1000);
                } else {
                    throw new Error(result.message || 'Güncelleme başarısız');
                }
            } catch (error) {
                alertDiv.className = 'alert alert-error';
                alertDiv.innerHTML = `❌ ${error.message}`;
                alertDiv.style.display = 'block';
            } finally {
                updateBtn.disabled = false;
                updateBtn.textContent = 'Güncelle';
            }
        }

        // çıkış yap
        async function logout() {
            try {
                await fetch('/simple-logout', { method: 'POST' });
                window.location.href = '/admin/login';
            } catch (error) {
                window.location.href = '/admin/login';
            }
        }
    </script>
</body>
</html>