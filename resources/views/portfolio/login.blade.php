<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>دخول الإدارة</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #090d16; color: white; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: #111827; padding: 30px; border-radius: 12px; border: 1px solid #1f2937; width: 320px; text-align: center; }
        input { width: 100%; padding: 10px; margin: 15px 0; background: #090d16; border: 1px solid #334155; color: white; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #6366f1; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="box">
        <h2>🔒 دخول لوحة الإدارة</h2>
        @if(session('error')) <p style="color:#ef4444; font-size:13px;">{{ session('error') }}</p> @endif
        <form action="{{ route('portfolio.login.post') }}" method="POST">
            @csrf
            <input type="password" name="password" placeholder="أدخل كلمة مرور الإدارة" required>
            <button type="submit">دخول</button>
        </form>
    </div>
</body>
</html>
