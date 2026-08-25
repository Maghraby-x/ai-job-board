# AI Job Board — مشروع Laravel (Summer Training)

نظام لوحة وظائف (Job Board) مبني بـ Laravel، فيه شات بوت ذكاء اصطناعي يساعد المرشحين والأدمن.

---

## 1. المحتوى الموجود في الملف المضغوط

هذا الملف يحتوي على **كل أكواد المشروع** (Models, Controllers, Migrations, Routes, Blade Views) لكنه **مش مشروع Laravel جاهز بالكامل** (يعني مفيهوش مجلد `vendor` أو ملفات Laravel الأساسية زي `bootstrap/`, `public/index.php`, إلخ) لأن ده بيتولد تلقائيًا لما تعمل `composer create-project`. الخطوات تحت هتخليك تركّب المشروع كامل في دقايق.

```
ai-job-board/
├── app/
│   ├── Http/Controllers/          (Auth, Candidate, Job, Admin, Chatbot)
│   ├── Http/Middleware/IsAdmin.php
│   ├── Http/Kernel.php
│   └── Models/                    (User, Category, JobPost, JobApplication)
├── database/
│   ├── migrations/                (users, categories, jobs, job_applications)
│   └── seeders/DatabaseSeeder.php
├── resources/views/               (layouts, auth, candidate, jobs, admin, chatbot)
├── routes/web.php
├── composer.json
└── .env.example
```

---

## 2. خطوات التشغيل (على جهازك)

### أ) المتطلبات
- PHP >= 8.1
- Composer
- MySQL
- Node.js (اختياري لو هتضيف Tailwind/Vite لاحقًا)

### ب) إنشاء مشروع Laravel جديد ودمج الأكواد
```bash
composer create-project laravel/laravel ai-job-board
cd ai-job-board
```
بعد كده انسخ محتوى المجلدات اللي بعتهالك (`app/`, `database/`, `resources/views/`, `routes/web.php`, `.env.example`) وحطها **فوق** نفس المجلدات في المشروع الجديد (استبدال الملفات الموجودة).

### ج) تجهيز البيئة
```bash
cp .env.example .env
php artisan key:generate
```
افتح `.env` وحط بيانات قاعدة البيانات بتاعتك + مفتاح OpenAI (اختياري لتفعيل الذكاء الاصطناعي):
```
DB_DATABASE=ai_job_board
DB_USERNAME=root
DB_PASSWORD=

OPENAI_API_KEY=sk-xxxxxxxx
```

### د) تثبيت الباكدجات المطلوبة
```bash
composer require laravel/sanctum guzzlehttp/guzzle
php artisan storage:link
```

### هـ) عمل الـ Migration و الـ Seeding
```bash
php artisan migrate --seed
```
هيتعمل تلقائيًا حساب أدمن:
```
Email: admin@jobboard.com
Password: password
```

### و) تشغيل السيرفر
```bash
php artisan serve
```
افتح المتصفح على: `http://localhost:8000`

---

## 3. شرح المميزات المتوفرة

| الميزة | الوصف |
|---|---|
| تسجيل / دخول / خروج | `RegisterController`, `LoginController` |
| بروفايل المرشح | تعديل الاسم، العمر، المهارات، رفع صورة و CV |
| تصفح الوظائف | فلترة حسب القسم / نوع العمل / بحث بالاسم |
| التقديم / إلغاء التقديم | من صفحة تفاصيل الوظيفة أو صفحة "تقديماتي" |
| إدارة الوظائف (أدمن) | إضافة / تعديل / حذف عبر `AdminJobController` |
| عرض كل المرشحين والتقديمات (أدمن) | `AdminController` |
| **شات بوت ذكاء اصطناعي** | ودجت عائم في كل الصفحات، بيرسل السؤال لـ `ChatbotController@ask` |

### كيف يشتغل الشات بوت؟
- **للمرشح**: بيبني "context" فيه بيانات بروفايله + الوظائف المتاحة، وبيبعتهم لموديل GPT عشان يرشح له وظيفة مناسبة أو يجاوب سؤاله.
- **للأدمن**: بعض الأسئلة الثابتة (عدد المرشحين، أكتر وظيفة تقديمات، كل الوظائف، وظائف قسم البرمجة) بيتم الرد عليها **مباشرة من قاعدة البيانات** (أدق وأسرع)، وأي سؤال تاني بيتبعت لـ GPT مع بيانات الوظائف كـ context.
- لو مفيش `OPENAI_API_KEY` في `.env`، الشات بوت هيرجع رسالة توضح إن الخدمة مش مفعّلة، وباقي المشروع هيفضل شغال عادي.

> ملحوظة: تقدر تستبدل OpenAI بأي API تاني (زي Gemini أو نموذج محلي) عن طريق تعديل دالة `askAI()` في `app/Http/Controllers/ChatbotController.php` بس.

### مميزة الـ Bonus (ترشيح الوظائف تلقائيًا)
منطق الترشيح موجود جوه `buildCandidateContext()` — بياخد Skills + Job Title + Profile Description ويحطهم في الـ prompt مع كل الوظائف المتاحة، فلما المرشح يسأل "ايه أنسب وظيفة ليا؟" الموديل بيرشحله بناءً على البيانات دي فعليًا.

---

## 4. خطوات رفع المشروع على GitHub

```bash
git init
git add .
git commit -m "Initial commit - AI Job Board"
git branch -M main
git remote add origin https://github.com/USERNAME/ai-job-board.git
git push -u origin main
```
بعد الرفع، حط لينك الريبو في ملف الجوجل شيت المطلوب في وصف المشروع.

---

## 5. تسجيل فيديو الديمو

- سجل شاشة وانت بتعمل: تسجيل مرشح جديد → تعديل بروفايل → تصفح وظائف → تقديم على وظيفة → استخدام الشات بوت → تسجيل دخول أدمن → إضافة وظيفة → عرض كل التقديمات.
- اعمل فولدر باسمك في Google Drive المطلوب وارفع الفيديو فيه.

---

## 6. أفكار لتطوير المشروع (اختياري)

- إضافة تصنيف تلقائي للسيرة الذاتية (Resume Parsing) باستخدام AI.
- إشعارات بريد إلكتروني عند قبول/رفض الطلب.
- صفحة "Match Score" توضح نسبة توافق المرشح مع كل وظيفة.
- تصميم أفضل باستخدام Tailwind CSS بدل الـ inline CSS البسيط الموجود حاليًا.
