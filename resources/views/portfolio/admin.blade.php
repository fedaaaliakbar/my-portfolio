<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة إدارة الموقع الشخصي</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background: #090d16;
            color: #f8fafc;
            margin: 0;
            padding: 30px 20px;
        }

        .container {
            max-width: 950px;
            margin: 0 auto;
        }

        .card {
            background: #111827;
            border: 1px solid #1f2937;
            padding: 24px;
            border-radius: 12px;
            margin-bottom: 24px;
        }

        h2 {
            margin-top: 0;
            color: #818cf8;
            border-bottom: 1px solid #1f2937;
            padding-bottom: 10px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        label {
            display: block;
            font-size: 13px;
            color: #94a3b8;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 14px;
            background: #090d16;
            border: 1px solid #334155;
            color: white;
            border-radius: 8px;
            box-sizing: border-box;
            font-family: inherit;
        }

        .btn {
            padding: 10px 20px;
            background: #6366f1;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-danger {
            background: #ef4444;
            padding: 6px 12px;
            font-size: 13px;
        }

        .alert {
            padding: 12px;
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid #10b981;
            color: #34d399;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: right;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #1f2937;
        }
    </style>
</head>

<body>
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h1 style="margin:0; font-size:22px;">⚙️ لوحة إدارة الـ Portfolio</h1>
            <a href="{{ route('portfolio.index') }}" class="btn" style="background:#334155;">👁️ معاينة الموقع</a>
        </div>

        @if(session('success'))
        <div class="alert">✅ {{ session('success') }}</div>
        @endif

        <div class="card">
            <h2>👤 البيانات الشخصية والسيرة الذاتية (C.V)</h2>
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid-2">
                    <div>
                        <label>الاسم الكامل (عربي):</label>
                        <input type="text" name="name_ar" value="{{ $profile->name_ar ?? '' }}" required>
                    </div>
                    <div>
                        <label>Full Name (English):</label>
                        <input type="text" name="name_en" value="{{ $profile->name_en ?? '' }}" required>
                    </div>
                    <div>
                        <label>المسمى الوظيفي (عربي):</label>
                        <input type="text" name="job_title_ar" value="{{ $profile->job_title_ar ?? 'مطور مواقع Laravel' }}" required>
                    </div>
                    <div>
                        <label>Job Title (English):</label>
                        <input type="text" name="job_title_en" value="{{ $profile->job_title_en ?? 'Laravel Web Developer' }}" required>
                    </div>
                </div>

                <label>نبذة تعريفية (عربي):</label>
                <textarea name="bio_ar" rows="2" required>{{ $profile->bio_ar ?? '' }}</textarea>

                <label>Bio (English):</label>
                <textarea name="bio_en" rows="2" required>{{ $profile->bio_en ?? '' }}</textarea>

                <div class="grid-2">
                    <div>
                        <label>ملف السيرة الذاتية (PDF فقط):</label>
                        <input type="file" name="cv_file" accept=".pdf">
                    </div>
                    <div>
                        <label>البريد الإلكتروني:</label>
                        <input type="email" name="email" value="{{ $profile->email ?? '' }}">
                    </div>
                    <div>
                        <label>رابط GitHub:</label>
                        <input type="url" name="github_url" value="{{ $profile->github_url ?? '' }}">
                    </div>
                    <div>
                        <label>رابط LinkedIn:</label>
                        <input type="url" name="linkedin_url" value="{{ $profile->linkedin_url ?? '' }}">
                    </div>
                </div>

                <button type="submit" class="btn">حفظ البيانات والسيرة الذاتية</button>
            </form>
        </div>

        <div class="card">
            <h2>🚀 إضافة مشروع جديد للمعرض</h2>
            <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid-2">
                    <div>
                        <label>اسم المشروع (عربي):</label>
                        <input type="text" name="title_ar" required>
                    </div>
                    <div>
                        <label>Project Title (English):</label>
                        <input type="text" name="title_en" required>
                    </div>
                </div>

                <label>وصف المشروع (عربي):</label>
                <textarea name="description_ar" rows="2" required></textarea>

                <label>Project Description (English):</label>
                <textarea name="description_en" rows="2" required></textarea>

                <div class="grid-2">
                    <div>
                        <label>التقنيات المستخدمة (افصل بينها بفاصلة):</label>
                        <input type="text" name="tags" placeholder="Laravel, SQLite, Blade, MVC" required>
                    </div>
                    <div>
                        <label>رابط المشروع على GitHub:</label>
                        <input type="url" name="github_url" placeholder="https://github.com...">
                    </div>
                </div>

                <label>لقطة شاشة لواجهة المشروع (صورة):</label>
                <input type="file" name="image" accept="image/*">

                <button type="submit" class="btn">نشر المشروع</button>
            </form>
        </div>

        <div class="card">
            <h2>📂 المشاريع الحالية ({{ $projects->count() }})</h2>
            <table>
                <thead>
                    <tr>
                        <th>المشروع</th>
                        <th>التقنيات</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($projects as $project)
                    <tr>
                        <td>{{ $project->title_ar }} ({{ $project->title_en }})</td>
                        <td>{{ $project->tags }}</td>
                        <td style="display: flex; gap: 8px;">
                            <a href="{{ route('projects.edit', $project->id) }}" class="btn" style="padding: 6px 12px; font-size: 13px; background: #0284c7;">تعديل</a>

                            <form action="{{ route('projects.destroy', $project->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">حذف</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>