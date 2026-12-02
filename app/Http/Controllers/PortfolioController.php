<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    // 1. الصفحة الرئيسية للزوار
    public function index()
    {
        $lang = session('lang', 'ar'); // اللغة الافتراضية العربية
        $profile = Profile::first();
        $projects = Project::latest()->get();

        return view('portfolio.index', compact('profile', 'projects', 'lang'));
    }

    // 2. تبديل اللغة الفوري بين العربية والإنجليزية
    public function switchLang($lang)
    {
        if (in_array($lang, ['ar', 'en'])) {
            session(['lang' => $lang]);
        }
        return redirect()->back();
    }

    // صفحة طلب كلمة المرور
    public function showLogin()
    {
        return view('portfolio.login');
    }

    // التحقق من كلمة المرور
    public function login(Request $request)
    {
        if ($request->password === env('ADMIN_PASSWORD', '123456')) {
            session(['is_admin' => true]);
            return redirect()->route('portfolio.admin');
        }
        return redirect()->back()->with('error', 'كلمة المرور غير صحيحة!');
    }


    // 3. لوحة الإدارة لتحديث البيانات وإضافة المشاريع
    public function admin()
    {
        if (!session('is_admin')) return redirect()->route('portfolio.login');
        $profile = Profile::first();
        $projects = Project::latest()->get();

        return view('portfolio.admin', compact('profile', 'projects'));
    }

    // 4. حفظ أو تحديث الملف الشخصي والسيرة الذاتية (PDF)
    public function updateProfile(Request $request)
    {
        if (!session('is_admin')) return redirect()->route('portfolio.login');
        $request->validate([
            'name_ar'      => 'required|string|max:255',
            'name_en'      => 'required|string|max:255',
            'job_title_ar' => 'required|string|max:255',
            'job_title_en' => 'required|string|max:255',
            'bio_ar'       => 'required|string',
            'bio_en'       => 'required|string',
            'cv_file'      => 'nullable|mimes:pdf|max:5120', // يقبل PDF حتى 5 ميجابايت
            'github_url'   => 'nullable|url',
            'linkedin_url' => 'nullable|url',
            'email'        => 'nullable|email',
        ]);

        $profile = Profile::first() ?? new Profile();
        $data = $request->except('cv_file');

        // رفع ملف السيرة الذاتية الجديد وحذف القديم إن وجد
        if ($request->hasFile('cv_file')) {
            if ($profile->cv_file) {
                Storage::disk('public')->delete($profile->cv_file);
            }
            $data['cv_file'] = $request->file('cv_file')->store('cv', 'public');
        }

        $profile->fill($data)->save();

        return redirect()->back()->with('success', 'تم تحديث الملف الشخصي والسيرة الذاتية بنجاح!');
    }

    // 5. إضافة مشروع جديد مع صورته
    public function storeProject(Request $request)
    {
        if (!session('is_admin')) return redirect()->route('portfolio.login');
        $request->validate([
            'title_ar'       => 'required|string|max:255',
            'title_en'       => 'required|string|max:255',
            'description_ar' => 'required|string',
            'description_en' => 'required|string',
            'tags'           => 'required|string|max:255',
            'github_url'     => 'nullable|url',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('projects', 'public');
        }

        Project::create($data);

        return redirect()->back()->with('success', 'تمت إضافة المشروع إلى معرض أعمالك بنجاح!');
    }

    // 6. حذف مشروع وصورته من السيرفر
    public function destroyProject($id)
    {
        if (!session('is_admin')) return redirect()->route('portfolio.login');
        $project = Project::findOrFail($id);

        if ($project->image) {
            Storage::disk('public')->delete($project->image);
        }

        $project->delete();

        return redirect()->back()->with('success', 'تم حذف المشروع بنجاح.');
    }

    public function editProject($id)
    {
        if (!session('is_admin')) return redirect()->route('portfolio.login');
        $project = Project::findOrFail($id);
        return view('portfolio.edit', compact('project'));
    }

    public function updateProject(Request $request, $id)
    {
        if (!session('is_admin')) return redirect()->route('portfolio.login');
        $project = Project::findOrFail($id);

        $request->validate([
            'title_ar'       => 'required|string|max:255',
            'title_en'       => 'required|string|max:255',
            'description_ar' => 'required|string',
            'description_en' => 'required|string',
            'tags'           => 'required|string|max:255',
            'github_url'     => 'nullable|url',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            if ($project->image) {
                Storage::disk('public')->delete($project->image);
            }
            $data['image'] = $request->file('image')->store('projects', 'public');
        }

        $project->update($data);

        return redirect()->route('portfolio.admin')->with('success', 'تم تحديث بيانات المشروع بنجاح!');
    }

}
