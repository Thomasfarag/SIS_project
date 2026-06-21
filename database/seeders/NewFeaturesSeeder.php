<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SystemSetting;
use App\Models\FeatureFlag;
use App\Models\MessageTemplate;
use App\Models\DocumentRejectionTemplate;

class NewFeaturesSeeder extends Seeder
{
    public function run(): void
    {
        // ─── System Settings for new features ────────────────────────────
        $settings = [
            ['key' => 'working_hours_start', 'value' => '09:00', 'type' => 'string', 'label' => 'بداية ساعات العمل', 'group' => 'general'],
            ['key' => 'working_hours_end', 'value' => '17:00', 'type' => 'string', 'label' => 'نهاية ساعات العمل', 'group' => 'general'],
            ['key' => 'closed_hours_auto_reply', 'value' => 'نعتذر، طلبك سيتم معالجته خلال ساعات العمل الرسمية (9 صباحاً - 5 مساءً)', 'type' => 'string', 'label' => 'رد تلقائي خارج ساعات العمل', 'group' => 'communication'],
            ['key' => 'session_timeout_minutes', 'value' => '30', 'type' => 'integer', 'label' => 'مدة انتهاء الجلسة بالدقائق', 'group' => 'security'],
            ['key' => 'maintenance_mode', 'value' => '0', 'type' => 'boolean', 'label' => 'وضع الصيانة', 'group' => 'general'],
            ['key' => 'maintenance_message', 'value' => 'النظام تحت الصيانة، نعتذر عن الإزعاج', 'type' => 'string', 'label' => 'رسالة وضع الصيانة', 'group' => 'general'],
            ['key' => 'auto_assignment_enabled', 'value' => '0', 'type' => 'boolean', 'label' => 'تفعيل التوزيع التلقائي للطلبات', 'group' => 'workflow'],
            ['key' => 'request_numbering_pattern', 'value' => 'REQ-{YEAR}-{SEQ}', 'type' => 'string', 'label' => 'نمط ترقيم الطلبات', 'group' => 'general'],
        ];

        foreach ($settings as $setting) {
            SystemSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        // ─── Feature Flags ────────────────────────────────────────────────
        $features = [
            ['key' => 'dark_mode', 'label' => 'الوضع الليلي', 'is_enabled' => true, 'description' => 'إتاحة الوضع الليلي للمستخدمين'],
            ['key' => 'two_factor_auth', 'label' => 'المصادقة الثنائية', 'is_enabled' => false, 'description' => 'تفعيل المصادقة الثنائية للموظفين'],
            ['key' => 'student_surveys', 'label' => 'استطلاعات الطلاب', 'is_enabled' => true, 'description' => 'إتاحة الاستطلاعات للطلاب'],
            ['key' => 'multi_language', 'label' => 'تعدد اللغات', 'is_enabled' => true, 'description' => 'إتاحة التبديل بين العربية والإنجليزية'],
            ['key' => 'request_escalation', 'label' => 'تصعيد الطلبات', 'is_enabled' => true, 'description' => 'تفعيل تصعيد الطلبات للمشرف'],
            ['key' => 'approval_workflow', 'label' => 'سير عمل الموافقات', 'is_enabled' => false, 'description' => 'تفعيل سير العمل متعدد المستويات'],
        ];

        foreach ($features as $feature) {
            FeatureFlag::updateOrCreate(
                ['key' => $feature['key']],
                $feature
            );
        }

        // ─── Message Templates ────────────────────────────────────────────
        $templates = [
            [
                'title' => 'موافقة على طلب',
                'content' => 'تم الموافقة على طلبك رقم {REQUEST_NUMBER}. يمكنك استلام المستند من مكتب شئون الطلاب.',
                'category' => 'approval',
                'is_active' => true,
            ],
            [
                'title' => 'رفض طلب',
                'content' => 'نعتذر، تم رفض طلبك رقم {REQUEST_NUMBER}. السبب: {REASON}',
                'category' => 'rejection',
                'is_active' => true,
            ],
            [
                'title' => 'تأخير في معالجة الطلب',
                'content' => 'نعتذر عن التأخير في معالجة طلبك رقم {REQUEST_NUMBER}. سيتم إنجازه خلال {DAYS} أيام.',
                'category' => 'general',
                'is_active' => true,
            ],
            [
                'title' => 'تذكير بمستندات ناقصة',
                'content' => 'نود تذكيرك بأن ملفك الشخصي يحتوي على مستندات ناقصة. يرجى رفع المستندات المطلوبة في أقرب وقت.',
                'category' => 'reminder',
                'is_active' => true,
            ],
        ];

        foreach ($templates as $template) {
            MessageTemplate::create($template);
        }

        // ─── Document Rejection Templates ─────────────────────────────────
        $rejectionTemplates = [
            ['title' => 'صورة غير واضحة', 'reason' => 'الصورة المرفوعة غير واضحة. يرجى رفع صورة أوضح.', 'is_active' => true],
            ['title' => 'مستند منتهي الصلاحية', 'reason' => 'المستند المرفوع منتهي الصلاحية. يرجى رفع مستند ساري.', 'is_active' => true],
            ['title' => 'نوع ملف غير مدعوم', 'reason' => 'نوع الملف المرفوع غير مدعوم. يرجى رفع ملف بصيغة PDF أو صورة.', 'is_active' => true],
            ['title' => 'بيانات غير مطابقة', 'reason' => 'البيانات في المستند لا تطابق بياناتك المسجلة. يرجى المراجعة.', 'is_active' => true],
            ['title' => 'مستند مقصوص', 'reason' => 'المستند المرفوع مقصوص أو غير كامل. يرجى رفع المستند كاملاً.', 'is_active' => true],
        ];

        foreach ($rejectionTemplates as $template) {
            DocumentRejectionTemplate::create($template);
        }

        $this->command->info('✅ تم إضافة الإعدادات والقوالب الجديدة بنجاح');
    }
}
