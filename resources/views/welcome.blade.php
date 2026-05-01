<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Şikayet & Öneri Sistemi</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container { 
            max-width: 1000px; 
            margin: 0 auto; 
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .header { 
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 40px 20px;
            text-align: center;
            position: relative;
        }
        .header h1 { font-size: 2.5em; margin-bottom: 10px; }
        .header p { font-size: 1.2em; opacity: 0.9; }
        
        .admin-access {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        .admin-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 8px 15px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.9em;
            transition: all 0.3s ease;
        }
        .admin-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }
        
        .action-bar {
            background: #f8f9fa;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e9ecef;
        }
        .create-btn {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .create-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
        }
        
        .complaints-section {
            padding: 40px;
        }
        .section-title {
            font-size: 1.8em;
            margin-bottom: 25px;
            color: #2c3e50;
            text-align: center;
        }
        
        .complaints-list {
            display: grid;
            gap: 20px;
        }
        .complaint-item {
            background: #f8f9fa;
            border-left: 4px solid #007bff;
            padding: 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .complaint-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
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
            font-size: 1.2em;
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
            margin-bottom: 10px;
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: bold;
        }
        .status-pending { background: #ffeaa7; color: #e17055; }
        .status-read { background: #74b9ff; color: #0984e3; }
        .status-resolved { background: #55efc4; color: #00b894; }
        .status-rejected { background: #fab1a0; color: #d63031; }
        
        .loading, .error, .empty-state { 
            text-align: center; 
            padding: 40px; 
            color: #6c757d;
        }
        .error { 
            color: #e74c3c;
            background: #fadbd8;
            border-radius: 8px;
        }
        
        .stats {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .stat-item {
            background: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            border: 2px solid #ecf0f1;
        }
        .stat-number {
            font-size: 1.8em;
            font-weight: bold;
            color: #2c3e50;
        }
        .stat-label {
            color: #7f8c8d;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 Şikayet & Öneri Sistemi</h1>
            <p>Topluluk şikayet ve öneri platformu</p>
            <div class="admin-access">
                <a href="/admin/login" class="admin-btn">🛡️ Yetkili Girişi</a>
            </div>
        </div>

        <div class="action-bar">
            <h3>📊 Tüm Şikayetler & Öneriler</h3>
            <a href="/create" class="create-btn">+ Yeni Şikayet/Öneri Oluştur</a>
        </div>

        <div class="complaints-section">
            <div class="stats">
                <div class="stat-item">
                    <div class="stat-number" id="totalCount">0</div>
                    <div class="stat-label">Toplam</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" id="pendingCount">0</div>
                    <div class="stat-label">Beklemede</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" id="resolvedCount">0</div>
                    <div class="stat-label">Çözüldü</div>
                </div>
            </div>

            <div id="complaints-container" class="complaints-list">
                <div class="loading">Şikayetler yükleniyor...</div>
            </div>
        </div>
    </div>

    <script>
        // API'den şikayetleri çek
        async function loadComplaints() {
            try {
                const response = await fetch('/complaints');
                const result = await response.json();
                
                const container = document.getElementById('complaints-container');
                
                if (result.success && result.complaints.length > 0) {
                    displayComplaints(result.complaints);
                    updateStats(result.complaints);
                } else {
                    container.innerHTML = '<div class="empty-state">📭 Henüz şikayet bulunmamaktadır. İlk şikayeti oluşturun!</div>';
                }
            } catch (error) {
                console.error('Şikayetler yüklenirken hata:', error);
                document.getElementById('complaints-container').innerHTML = 
                    '<div class="error">Şikayetler yüklenirken bir hata oluştu.</div>';
            }
        }

        function displayComplaints(complaints) {
            const container = document.getElementById('complaints-container');
            container.innerHTML = '';
            
            complaints.forEach(complaint => {
                const complaintEl = document.createElement('div');
                complaintEl.className = 'complaint-item';
                complaintEl.innerHTML = `
                    <div class="complaint-header">
                        <div class="complaint-title">${complaint.title}</div>
                        <div class="complaint-meta">
                            <span>👤 ${complaint.user_name}</span>
                            <span>📅 ${new Date(complaint.created_at).toLocaleDateString('tr-TR')}</span>
                        </div>
                    </div>
                    <div class="complaint-desc">${complaint.description}</div>
                    <div class="complaint-meta">
                        <span>📝 ${complaint.type === 'complaint' ? 'Şikayet' : 'Öneri'}</span>
                        <span class="status-badge status-${complaint.status}">
                            ${getStatusText(complaint.status)}
                        </span>
                    </div>
                `;
                container.appendChild(complaintEl);
            });
        }

        function updateStats(complaints) {
            const total = complaints.length;
            const pending = complaints.filter(c => c.status === 'pending').length;
            const resolved = complaints.filter(c => c.status === 'resolved').length;
            
            document.getElementById('totalCount').textContent = total;
            document.getElementById('pendingCount').textContent = pending;
            document.getElementById('resolvedCount').textContent = resolved;
        }

        function getStatusText(status) {
            const statusMap = {
                'pending': '🔴 Beklemede',
                'read': '🔵 Okundu', 
                'resolved': '🟢 Çözüldü',
                'rejected': '⚫ Reddedildi'
            };
            return statusMap[status] || status;
        }

        // Sayfa yüklendiğinde çalıştır
        document.addEventListener('DOMContentLoaded', loadComplaints);
    </script>
</body>
</html>