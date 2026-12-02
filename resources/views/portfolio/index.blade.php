<!DOCTYPE html>
<html lang="{{ $lang }}" dir="{{ $lang == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile ? ($lang == 'ar' ? $profile->name_ar : $profile->name_en) : 'Portfolio' }}</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        :root {
            --bg: #090d16;
            --card: #111827;
            --border: #1f2937;
            --primary: #6366f1;
            --text: #f8fafc;
            --muted: #94a3b8;
        }

        body {
            font-family: 'Tajawal', 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            margin: 0;
            line-height: 1.7;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 8%;
            background: rgba(9, 13, 22, 0.9);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-weight: 800;
            font-size: 20px;
            color: var(--primary);
            text-decoration: none;
        }

        .nav-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .lang-btn {
            padding: 6px 14px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--card);
            color: var(--text);
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .lang-btn:hover {
            border-color: var(--primary);
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .hero {
            padding: 80px 0 60px;
            text-align: center;
            background: radial-gradient(circle at top, rgba(99, 102, 241, 0.15), transparent 60%);
        }

        .hero-badge {
            display: inline-block;
            padding: 6px 16px;
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid rgba(99, 102, 241, 0.3);
            color: #818cf8;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .hero h1 {
            font-size: 42px;
            margin: 0 0 16px;
            font-weight: 800;
        }

        .hero p {
            max-width: 650px;
            margin: 0 auto 30px;
            color: var(--muted);
            font-size: 18px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            padding: 12px 26px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.35);
        }

        .btn-outline {
            padding: 12px 24px;
            background: var(--card);
            border: 1px solid var(--border);
            color: var(--text);
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
        }

        .btn-outline:hover {
            border-color: var(--primary);
        }

        .section-title {
            font-size: 26px;
            font-weight: 800;
            margin: 50px 0 25px;
            text-align: center;
        }

        .skills-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
            margin-bottom: 60px;
        }

        .skill-chip {
            padding: 10px 20px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
            margin-bottom: 80px;
        }

        .project-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            transition: 0.3s;
            display: flex;
            flex-direction: column;
        }

        .project-card:hover {
            transform: translateY(-6px);
            border-color: var(--primary);
        }

        .project-img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            background: #1e293b;
            border-bottom: 1px solid var(--border);
        }

        .project-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .project-body h3 {
            margin: 0 0 10px;
            font-size: 19px;
        }

        .project-body p {
            color: var(--muted);
            font-size: 14px;
            margin: 0 0 16px;
            flex-grow: 1;
        }

        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 18px;
        }

        .tag {
            font-size: 12px;
            padding: 3px 10px;
            background: rgba(99, 102, 241, 0.15);
            color: #a5b4fc;
            border-radius: 6px;
            font-weight: 600;
        }

        .footer {
            text-align: center;
            padding: 30px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 14px;
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <a href="{{ route('portfolio.index') }}" class="logo">&lt;{{ $profile ? ($lang == 'ar' ? $profile->name_ar : $profile->name_en) : 'DevPortfolio' }} /&gt;</a>
        <div class="nav-actions">
            @if($lang == 'ar')
            <a href="{{ route('lang.switch', 'en') }}" class="lang-btn">🌐 English</a>
            @else
            <a href="{{ route('lang.switch', 'ar') }}" class="lang-btn">🌐 العربية</a>
            @endif
            @if(session('is_admin'))
            <a href="{{ route('portfolio.admin') }}" class="lang-btn" style="color: #818cf8;">⚙️ {{ $lang == 'ar' ? 'الإدارة' : 'Admin' }}</a>
            @endif
        </div>
    </nav>

    <div class="container">
        <section class="hero">
            <span class="hero-badge">{{ $profile ? ($lang == 'ar' ? $profile->job_title_ar : $profile->job_title_en) : 'Laravel Web Developer' }}</span>
            <h1>{{ $profile ? ($lang == 'ar' ? $profile->name_ar : $profile->name_en) : ($lang == 'ar' ? 'أهلاً بك في معرض أعمالي' : 'Welcome to My Portfolio') }}</h1>
            <p>{{ $profile ? ($lang == 'ar' ? $profile->bio_ar : $profile->bio_en) : ($lang == 'ar' ? 'قم بإضافة بياناتك الشخصية ومشاريعك من لوحة الإدارة.' : 'Add your profile details and projects from the admin panel.') }}</p>
            <div class="hero-buttons">
                @if($profile && $profile->cv_file)
                <a href="{{ asset('assets/' . $profile->cv_file) }}" download class="btn-primary">
                    📄 {{ $lang == 'ar' ? 'تحميل السيرة الذاتية (C.V)' : 'Download C.V (PDF)' }}
                </a>
                @endif
                @if($profile && $profile->github_url)
                <a href="{{ $profile->github_url }}" target="_blank" class="btn-outline">GitHub</a>
                @endif
                @if($profile && $profile->linkedin_url)
                <a href="{{ $profile->linkedin_url }}" target="_blank" class="btn-outline">LinkedIn</a>
                @endif
                @if($profile && $profile->email)
                <a href="mailto:{{ $profile->email }}" class="btn-outline">{{ $lang == 'ar' ? 'تواصل معي' : 'Contact Me' }}</a>
                @endif
            </div>
        </section>

        <h2 class="section-title">{{ $lang == 'ar' ? 'المهارات والتقنيات' : 'Technical Skills' }}</h2>
        <div class="skills-grid">
            <span class="skill-chip">PHP 8</span>
            <span class="skill-chip">Laravel Framework</span>
            <span class="skill-chip">Eloquent ORM</span>
            <span class="skill-chip">MVC Architecture</span>
            <span class="skill-chip">MySQL & SQLite</span>
            <span class="skill-chip">Blade Templates</span>
            <span class="skill-chip">HTML5 & CSS3</span>
            <span class="skill-chip">Git & GitHub</span>
        </div>

        <h2 class="section-title">{{ $lang == 'ar' ? 'أبرز المشاريع البرمجية' : 'Featured Projects' }}</h2>
        @if($projects->isEmpty())
        <p style="text-align: center; color: var(--muted); margin-bottom: 60px;">{{ $lang == 'ar' ? 'لا توجد مشاريع مضافة بعد.' : 'No projects added yet.' }}</p>
        @else
        <div class="projects-grid">
            @foreach($projects as $project)
            <div class="project-card">
                @if($project->image)
                <img src="{{ asset('storage/' . $project->image) }}" alt="Project" class="project-img">
                @else
                <div class="project-img" style="display:flex; align-items:center; justify-content:center; color:#475569; font-weight:bold;">Laravel Project</div>
                @endif
                <div class="project-body">
                    <h3>{{ $lang == 'ar' ? $project->title_ar : $project->title_en }}</h3>
                    <p>{{ $lang == 'ar' ? $project->description_ar : $project->description_en }}</p>
                    <div class="tags">
                        @foreach(explode(',', $project->tags) as $tag)
                        <span class="tag">{{ trim($tag) }}</span>
                        @endforeach
                    </div>
                    @if($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank" class="btn-outline" style="text-align:center; padding: 8px;">{{ $lang == 'ar' ? '🔗 استعراض الكود (GitHub)' : '🔗 View Source Code' }}</a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    <footer class="footer">&copy; {{ date('Y') }} {{ $profile ? ($lang == 'ar' ? $profile->name_ar : $profile->name_en) : 'Developer Portfolio' }} - Built with Laravel</footer>
</body>

</html>