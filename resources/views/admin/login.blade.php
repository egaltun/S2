<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yetkili Girişi - Şikayet Sistemi</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-container { 
            width: 100%;
            max-width: 400px; 
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .header { 
            background: linear-gradient(135deg, #28a745, #1e7e34);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 { font-size: 1.8em; margin-bottom: 10px; }
        .header p { opacity: 0.9; }
        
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
            border-color: #28a745;
        }
        
        .btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background: linear-gradient(135deg, #28a745, #1e7e34);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
            margin-top: 10px;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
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
            color: #6c757d;
            text-decoration: none;
        }
        .back-link:hover {
            color: #495057;
        }
        
        .admin-hint {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 20px;
            font-size: 0.85em;
            color: #856404;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="header">
            <h1>🛡️ Yetkili Girişi</h1>
            <p>Şikayet yönetim paneli</p>
        </div>

        <div class="form-container">
            <div class="admin-hint">
                💡 <strong>Sistemde kayıtlı yetkili bilgilerinizi giriniz</strong>
            </div>
            
            <div id="alert" class="alert"></div>
            
            <form id="loginForm">
                <div class="form-group">
                    <label for="username">👤 Kullanıcı Adı</label>
                    <input type="text" id="username" name="username" class="form-control" 
                           placeholder="Kullanıcı adınızı girin" required>
                </div>
                
                <div class="form-group">
                    <label for="password">🔒 Şifre</label>
                    <input type="password" id="password" name="password" class="form-control" 
                           placeholder="Şifrenizi girin" required>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    🚀 Giriş Yap
                </button>
                
                <button type="button" class="btn btn-secondary" onclick="window.location.href='/'">
                    ← Ana Sayfaya Dön
                </button>
            </form>
            
            <a href="/" class="back-link">← Şikayet sistemine geri dön</a>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = {
                username: document.getElementById('username').value,
                password: document.getElementById('password').value
            };
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const alertDiv = document.getElementById('alert');
            
            // butonu devre dışı bırak
            submitBtn.disabled = true;
            submitBtn.textContent = 'Giriş yapılıyor...';
            alertDiv.style.display = 'none';
            
            try {
                const response = await fetch('/simple-login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(formData)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    // başarılı - dashboarda yönlendir
                    window.location.href = '/admin/dashboard';
                } else {
                    throw new Error(result.message || 'Giriş başarısız!');
                }
                
            } catch (error) {
                alertDiv.className = 'alert alert-error';
                alertDiv.innerHTML = `❌ ${error.message}`;
                alertDiv.style.display = 'block';
            } finally {
                // butonu tekrar aktif et
                submitBtn.disabled = false;
                submitBtn.textContent = '🚀 Giriş Yap';
            }
        });
    </script>
</body>
</html>