<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المشروع</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', sans-serif; background: #090d16; color: #f8fafc; margin: 0; padding: 30px 20px; }
        .container { max-width: 850px; margin: 0 auto; }
        .card { background: #111827; border: 1px solid #1f2937; padding: 24px; border-radius: 12px; }
        h2 { margin-top: 0; color: #818cf8; border-bottom: 1px solid #1f2937; padding-bottom: 10px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        label { display: block; font-size: 13px; color: #94a3b8; margin-bottom: 6px; font-weight: bold; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 14px; background: #090d16; border: 1px solid #334155; color: white; border-radius: 8px; box-sizing: border-box; font-family: inherit; }
        .btn { padding: 10px 20px; background: #6366f1; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block; }
        .preview-img { width: 200px; height: 110px; object-fit: cover; border-radius: 8px; border: 1px solid #334155; margin-bottom: 12px; display: block; }
    </style>
</head>
<body>
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h1 style="margin:0; font-size:22px;">✏️ تعديل المشروع: {{ $project->title_ar }}</h1>
            <a href="{{ route('portfolio.admin') }}" class="btn" style="background:#334155;">→ العودة للوحة الإدارة</a>
        </div>

        <div class="card">
            <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid-2">
                    <div>
                        <label>اسم المشروع (عربي):</label>
                        <input type="text" name="title_ar" value="{{ $project->title_ar }}" required>
                    </div>
                    <div>
                        <label>Project Title (English):</label>
                        <input type="text" name="title_en" value="{{ $project->title_en }}" required>
                    </div>
                </div>

                <label>وصف المشروع (عربي):</label>
                <textarea name="description_ar" rows="3" required>{{ $project->description_ar }}</textarea>

                <label>Project Description (English):</label>
                <textarea name="description_en" rows="3" required>{{ $project->description_en }}</textarea>

                <div class="grid-2">
                    <div>
                        <label>التقنيات المستخدمة (افصل بينها بفاصلة):</label>
                        <input type="text" name="tags" value="{{ $project->tags }}" required>
                    </div>
                    <div>
                        <label>رابط المشروع على GitHub:</label>
                        <input type="url" name="github_url" value="{{ $project->github_url }}">
                    </div>
                </div>

                <label>صورة المشروع (اتركها فارغة إذا لم ترد تغيير الصورة الحالية):</label>
                @if($project->image)
                    <img src="{{ asset('storage/' . $project->image) }}" alt="Current Image" class="preview-img">
                @endif
                <input type="file" name="image" accept="image/*">

                <button type="submit" class="btn">حفظ التعديلات</button>
            </form>
        </div>
    </div>
</body>
</html>
