<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Şikayet/Oneri Oluştur</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container { 
            max-width: 600px; 
            margin: 0 auto; 
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .header { 
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 { font-size: 2em; margin-bottom: 10px; }
        
        .form-container {
            padding: 40px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #2c3e50;
        }
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s ease;
        }
        .form-control:focus {
            outline: none;
            border-color: #3498db;
        }
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .type-selector {
            display: flex;
            gap: 15px;
        }
        .type-option {
            flex: 1;
            text-align: center;
        }
        .type-option input[type="radio"] {
            display: none;
        }
        .type-option label {
            display: block;
            padding: 15px;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .type-option input[type="radio"]:checked + label {
            border-color: #3498db;
            background: #3498db;
            color: white;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        .btn {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }
        .btn-secondary {
            background: #95a5a6;
            color: white;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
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
        
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #3498db;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📝 Yeni Şikayet/Öneri Oluştur</h1>
        </div>

        <div class="form-container">
            <div id="alert" class="alert"></div>
            
            <form id="complaintForm">
                <div class="form-group">
                    <label for="user_name">👤 Adınız Soyadınız</label>
                    <input type="text" id="user_name" name="user_name" class="form-control" 
                           placeholder="Adınızı ve soyadınızı giriniz" required>
                </div>
                
                <div class="form-group">
                    <label for="title">📌 Konu/Başlık</label>
                    <input type="text" id="title" name="title" class="form-control" 
                           placeholder="Şikayet/önerinizin konusunu yazın" required>
                </div>
                
                <div class="form-group">
                    <label for="description">📝 Açıklama</label>
                    <textarea id="description" name="description" class="form-control" 
                              placeholder="Şikayet/önerinizin detaylı açıklamasını yazın..." required></textarea>
                </div>
                
                <div class="form-group">
                    <label>🗂️ Tür Seçin</label>
                    <div class="type-selector">
                        <div class="type-option">
                            <input type="radio" id="type_complaint" name="type" value="complaint" checked>
                            <label for="type_complaint">🚨 Şikayet</label>
                        </div>
                        <div class="type-option">
                            <input type="radio" id="type_suggestion" name="type" value="suggestion">
                            <label for="type_suggestion">💡 Öneri</label>
                        </div>
                    </div>
                </div>
                
                <div class="btn-group">
                    <button type="button" class="btn btn-secondary" onclick="window.location.href='/'">
                        ← İptal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        📨 Gönder
                    </button>
                </div>
            </form>
            
            <a href="/" class="back-link">← Ana sayfaya dön</a>
        </div>
    </div>

    <script>
        document.getElementById('complaintForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const alertDiv = document.getElementById('alert');
            
            // butonu devre dışı bırak
            submitBtn.disabled = true;
            submitBtn.textContent = 'Gönderiliyor...';
            alertDiv.style.display = 'none';
            
            try {
                const response = await fetch('/complaints', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(Object.fromEntries(formData))
                });
                
                const result = await response.json();
                
                if (result.success) {
                    // başarılı mesajı göster
                    alertDiv.className = 'alert alert-success';
                    alertDiv.innerHTML = `✅ ${result.message}`;
                    alertDiv.style.display = 'block';
                    
                    // formu temizle
                    this.reset();
                    
                    // 2 saniye sonra ana sayfaya yönlendir
                    setTimeout(() => {
                        window.location.href = '/';
                    }, 2000);
                } else {
                    throw new Error(result.message || 'Bir hata oluştu');
                }
                
            } catch (error) {
                alertDiv.className = 'alert alert-error';
                alertDiv.innerHTML = `❌ ${error.message}`;
                alertDiv.style.display = 'block';
            } finally {
                // butonu tekrar aktif et
                submitBtn.disabled = false;
                submitBtn.textContent = '📨 Gönder';
            }
        });
    </script>
</body>
</html>