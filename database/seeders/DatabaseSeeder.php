<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\Project;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Profile::create([
            'name_ar'      => 'فداء عبدالوهاب',
            'name_en'      => 'Fedaa Abdulwahab',
            'job_title_ar' => 'مطور مواقع ويب',
            'job_title_en' => 'Full-Stack Developer',
            'bio_ar'       => 'مطورة برمجيات وتطبيقات ويب متكاملة شغوفة ببناء أنظمة رقمية ذكية، آمنة، وقابلة للتوسع. أمتلك خبرة عملية في تصميم قواعد البيانات المترابطة، تطوير واجهات المستخدم، وهندسة الخلفيات البرمجية.',
            'bio_en'       => 'Full-Stack Software Developer passionate about building smart, secure, and scalable digital systems. Experienced in relational database design, user interface development, and backend architecture.',
            'cv_file'      => 'cv.pdf',
            'github_url'   => 'https://github.com/fedaaaliakbar',
            'linkedin_url' => 'https://www.linkedin.com/in/fedaa-abdulwahab',
            'email'        => 'fedaaabdulwahab1@email.com',
        ]);

        Project::create([
            'title_ar'       => 'نظام نقاط البيع وإدارة المخزون',
            'title_en'       => 'Point of Sale & Inventory System',
            'description_ar' => 'نظام متكامل لإدارة المبيعات والمخزون يدعم مسح الباركود، الحساب التلقائي للفواتير، خصم الكميات آلياً عند البيع، وتوليد إيصالات الدفع.',
            'description_en' => 'An integrated sales and inventory management system featuring barcode scanning, automated invoice calculations, real-time stock deduction, and receipt generation.',
            'image'          => 'pos.png',
            'tags'           => 'Laravel, SQLite, Blade, MVC, JavaScript',
            'github_url'     => 'https://github.com/fedaaaliakbar/laravel-pos-system.git',
        ]);
    }
}
