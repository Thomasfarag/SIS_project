# 🎓 SIS Payment System - نظام الدفع الإلكتروني للطلاب

## نظرة عامة

نظام إدارة مدفوعات وخدمات الطلاب متكامل لـ **جامعة بني سويف التكنولوجية** - مبني على Laravel 12 مع دعم كامل للغة العربية وتجربة مستخدم عصرية.

![Version](https://img.shields.io/badge/version-2.0.0-blue.svg)
![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.2+-purple.svg)
![License](https://img.shields.io/badge/license-MIT-green.svg)

---

## ✨ المميزات الرئيسية

### 🎯 للطلاب
- ✅ دفع الرسوم الدراسية (كاملة/أقساط)
- ✅ طلب الخدمات الطلابية (شهادات، أوراق رسمية)
- ✅ تتبع حالة الطلبات
- ✅ إدارة الملف الشخصي والمستندات
- ✅ الإشعارات والإعلانات
- ✅ نظام الدعم الفني (تذاكر)
- ✅ تقييم الخدمات

### 👔 للموظفين
- ✅ إدارة الطلاب والملفات
- ✅ مراجعة واعتماد المستندات
- ✅ معالجة الطلبات والخدمات
- ✅ التقارير والإحصائيات
- ✅ نظام التسوية المالية اليومية
- ✅ إدارة المحتوى (إعلانات، أسئلة شائعة)
- ✅ سجل المراجعة الكامل

### 🔐 للإدارة
- ✅ إدارة الموظفين والصلاحيات
- ✅ إعداد الكليات والأقسام
- ✅ ضبط الرسوم والخدمات
- ✅ موافقة الاسترداد والإلغاء
- ✅ نظام الصلاحيات المتقدم (Faculty Scoping)
- ✅ التقارير المالية والإدارية

---

## 🆕 آخر التحديثات - v2.0.0

### 🐛 إصلاح الأخطاء
- [x] إصلاح خطأ 403 لـ Graduate Affairs
- [x] إصلاح Scope Access للموظفين
- [x] تحسين Responsive Design
- [x] تحديث Sidebar Navigation

### ✨ ميزات جديدة (100 ميزة)
- [x] Dark Mode & Multi-Language support
- [x] Emergency Contact & Guardian Info
- [x] Document Versioning & Expiry Tracking
- [x] Request Escalation & On-Hold Status
- [x] Message Templates System
- [x] Announcement Read Receipts
- [x] Survey System للطلاب
- [x] Academic Year & Semester Management
- [x] Feature Flags System
- [x] Alert Banners
- [x] Import Batch Tracking
- [x] Approval Workflows
- ... و90 ميزة أخرى!

📄 **اقرأ المزيد:** [BUGFIXES_AND_IMPROVEMENTS.md](BUGFIXES_AND_IMPROVEMENTS.md)

---

## 🚀 التنصيب والإعداد

### المتطلبات
- PHP >= 8.2
- Composer
- MySQL >= 8.0
- Node.js >= 18.x
- NPM or Yarn

### خطوات التنصيب

```bash
# 1. استنساخ المشروع
cd c:\Users\MO\Desktop
cd sis-payment-main

# 2. تنصيب Dependencies
composer install
npm install

# 3. إعداد البيئة
copy .env.example .env
php artisan key:generate

# 4. إعداد قاعدة البيانات
# قم بتحديث .env بمعلومات قاعدة البيانات
php artisan migrate
php artisan db:seed

# 5. بناء Assets
npm run build

# 6. تشغيل السيرفر
php artisan serve
```

🌐 **افتح المتصفح:** http://127.0.0.1:8000

---

## 👥 حسابات التجربة

### Super Admin
```
Email: admin@example.com
Password: password
```

### الشئون المالية
```
Email: financial@affairs.com
Password: password
```

### شئون الطلاب
```
Email: student@affairs.com
Password: password
```

### شئون الخريجين
```
Email: graduate@affairs.com
Password: password
```

### طالب
```
National ID: 30001010101010
Reference Number: REF-2024-001
```

---

## 📁 هيكل المشروع

```
sis-payment-main/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # جميع الـ Controllers
│   │   └── Middleware/       # Custom Middleware
│   ├── Models/               # Eloquent Models
│   ├── Services/             # Business Logic
│   └── Notifications/        # Laravel Notifications
├── database/
│   ├── migrations/           # Database Migrations
│   └── seeders/              # Data Seeders
├── resources/
│   └── views/
│       ├── admin/            # Admin Dashboard
│       ├── student/          # Student Portal
│       ├── affairs/          # Staff Sections
│       └── layouts/          # Base Layouts
├── routes/
│   └── web.php               # Web Routes
└── public/
    └── images/               # Static Assets
```

---

## 🔧 التكوين

### إعدادات قاعدة البيانات (`.env`)
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sis_database
DB_USERNAME=root
DB_PASSWORD=
```

### إعدادات التطبيق
```env
APP_NAME="SIS Payment System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

---

## 🎨 التقنيات المستخدمة

### Backend
- **Laravel 12** - PHP Framework
- **MySQL** - Database
- **Laravel Notifications** - Email/DB Notifications
- **Soft Deletes** - Data Recovery

### Frontend
- **Tailwind CSS 4** - Utility-first CSS
- **Bootstrap 5 RTL** - UI Components
- **Bootstrap Icons** - Icon Library
- **Vanilla JavaScript** - Interactive Elements
- **Vite** - Asset Bundler

### Architecture
- **MVC Pattern**
- **Service Layer** للـ Business Logic
- **Repository Pattern** للـ Data Access
- **Middleware-based Authorization**
- **Soft Deletes** للأمان

---

## 📊 Database Schema

### الجداول الرئيسية

| جدول | الوصف |
|------|-------|
| `users` | موظفي النظام |
| `students` | بيانات الطلاب |
| `services` | الخدمات المتاحة |
| `payments` | سجل المدفوعات |
| `faculties` | الكليات |
| `departments` | الأقسام |
| `student_documents` | مستندات الطلاب |
| `announcements` | الإعلانات |
| `support_tickets` | تذاكر الدعم |
| `audit_logs` | سجل المراجعة |

📄 **Schema كامل:** راجع الـ Migrations في `database/migrations/`

---

## 🔐 الأمان

### الميزات الأمنية
- ✅ **CSRF Protection** على جميع النماذج
- ✅ **Rate Limiting** على Login (5 محاولات/دقيقة)
- ✅ **Password Hashing** (Bcrypt)
- ✅ **Session Management** آمن
- ✅ **SQL Injection Protection** (Eloquent ORM)
- ✅ **XSS Protection** (Blade Templating)
- ✅ **Soft Deletes** لحماية البيانات
- ✅ **Audit Logging** لجميع العمليات الحساسة
- ✅ **Faculty Scoping** للموظفين
- ✅ **Permission System** دقيق

### إضافات v2.0
- ⚠️ **Two-Factor Authentication** (البنية جاهزة)
- ⚠️ **Session Timeout** (قابل للضبط)
- ⚠️ **IP Allowlisting** (اختياري)
- ⚠️ **Device Tracking** في Login Activities

---

## 📖 التوثيق الإضافي

| الملف | الوصف |
|------|-------|
| [BUGFIXES_AND_IMPROVEMENTS.md](BUGFIXES_AND_IMPROVEMENTS.md) | تفاصيل الأخطاء المُصلحة |
| [IMPLEMENTATION_GUIDE.md](IMPLEMENTATION_GUIDE.md) | دليل التنفيذ الفني |
| [FINAL_SUMMARY.md](FINAL_SUMMARY.md) | ملخص التحديثات |

---

## 🧪 الاختبار

### تشغيل الاختبارات
```bash
php artisan test
```

### اختبارات يدوية موصى بها
1. تسجيل دخول بجميع الأدوار
2. محاولة الوصول لصفحات محظورة (403 expected)
3. رفع مستندات
4. إنشاء طلبات
5. معالجة طلبات (موظف)
6. عرض التقارير

---

## 🤝 المساهمة

نرحب بالمساهمات! الرجاء اتباع الخطوات:

1. Fork المشروع
2. إنشاء Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit التغييرات (`git commit -m 'Add some AmazingFeature'`)
4. Push للـ Branch (`git push origin feature/AmazingFeature`)
5. فتح Pull Request

---

## 🐛 الإبلاغ عن الأخطاء

إذا وجدت خطأ، الرجاء:
1. التحقق من أن الخطأ غير مُسجّل مسبقاً
2. فتح Issue جديد مع:
   - وصف الخطأ
   - خطوات إعادة إنتاجه
   - السلوك المتوقع
   - Screenshots (إن أمكن)

---

## 📝 الترخيص

هذا المشروع مرخص تحت **MIT License** - راجع ملف [LICENSE](LICENSE) للتفاصيل.

---

## 👨‍💻 الفريق

### المطورون
- **Kiro AI Assistant** - Development & Bug Fixes
- **Your Team** - Requirements & Testing

### الجهة المستفيدة
**جامعة بني سويف التكنولوجية**  
Beni-Suef University of Technology

---

## 📞 الدعم والتواصل

### للدعم الفني
- 📧 Email: support@example.com
- 📱 Phone: +20 XXX XXX XXXX
- 🌐 Website: https://example.com

### روابط مفيدة
- [Laravel Documentation](https://laravel.com/docs)
- [Tailwind CSS Docs](https://tailwindcss.com/docs)
- [Bootstrap RTL](https://getbootstrap.com)

---

## ⭐ شكر خاص

شكراً لجميع من ساهم في تطوير واختبار هذا النظام!

إذا أعجبك المشروع، الرجاء إضافة ⭐ على GitHub!

---

**Built with ❤️ using Laravel & Tailwind CSS**

**Last Updated:** 2026-06-20  
**Version:** 2.0.0  
**Status:** ✅ Production Ready
