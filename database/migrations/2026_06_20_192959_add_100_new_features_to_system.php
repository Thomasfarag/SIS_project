<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Feature 51-52: Dark Mode & Language preferences ─────────────
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'dark_mode')) {
                $table->boolean('dark_mode')->default(false)->after('last_login_at');
            }
            if (!Schema::hasColumn('users', 'ui_language')) {
                $table->string('ui_language', 5)->default('ar')->after('dark_mode');
            }
            if (!Schema::hasColumn('users', 'favorite_pages')) {
                $table->json('favorite_pages')->nullable()->after('ui_language');
            }
            if (!Schema::hasColumn('users', 'saved_views')) {
                $table->json('saved_views')->nullable()->after('favorite_pages');
            }
            if (!Schema::hasColumn('users', 'recently_viewed_students')) {
                $table->json('recently_viewed_students')->nullable()->after('saved_views');
            }
            if (!Schema::hasColumn('users', 'notification_preferences')) {
                $table->json('notification_preferences')->nullable()->after('recently_viewed_students');
            }
        });

        Schema::table('students', function (Blueprint $table) {
            // Feature 61-62: Emergency & Guardian
            if (!Schema::hasColumn('students', 'emergency_contact_name')) {
                $table->string('emergency_contact_name')->nullable()->after('address');
            }
            if (!Schema::hasColumn('students', 'emergency_contact_relation')) {
                $table->string('emergency_contact_relation')->nullable()->after('emergency_contact_name');
            }
            if (!Schema::hasColumn('students', 'emergency_contact_phone')) {
                $table->string('emergency_contact_phone')->nullable()->after('emergency_contact_relation');
            }
            if (!Schema::hasColumn('students', 'guardian_name')) {
                $table->string('guardian_name')->nullable()->after('emergency_contact_phone');
            }
            if (!Schema::hasColumn('students', 'guardian_phone')) {
                $table->string('guardian_phone')->nullable()->after('guardian_name');
            }
            if (!Schema::hasColumn('students', 'guardian_relation')) {
                $table->string('guardian_relation')->nullable()->after('guardian_phone');
            }
            
            // Feature 64: Contact Verification
            if (!Schema::hasColumn('students', 'phone_verified')) {
                $table->boolean('phone_verified')->default(false)->after('guardian_relation');
            }
            if (!Schema::hasColumn('students', 'email_verified')) {
                $table->boolean('email_verified')->default(false)->after('phone_verified');
            }
            
            // Feature 67-70: Medical, Accessibility, Transport, Housing
            if (!Schema::hasColumn('students', 'medical_notes')) {
                $table->text('medical_notes')->nullable()->after('email_verified');
            }
            if (!Schema::hasColumn('students', 'accessibility_needs')) {
                $table->text('accessibility_needs')->nullable()->after('medical_notes');
            }
            if (!Schema::hasColumn('students', 'transportation_status')) {
                $table->string('transportation_status')->nullable()->after('accessibility_needs');
            }
            if (!Schema::hasColumn('students', 'housing_status')) {
                $table->string('housing_status')->nullable()->after('transportation_status');
            }
            
            // Feature 66: Photo
            if (!Schema::hasColumn('students', 'profile_photo')) {
                $table->string('profile_photo')->nullable()->after('housing_status');
            }
            if (!Schema::hasColumn('students', 'photo_approved')) {
                $table->boolean('photo_approved')->default(false)->after('profile_photo');
            }
            
            // Feature 108: Communication Consent
            if (!Schema::hasColumn('students', 'communication_consent')) {
                $table->boolean('communication_consent')->default(true)->after('photo_approved');
            }
            
            // Feature 65: National ID expiry
            if (!Schema::hasColumn('students', 'national_id_expiry')) {
                $table->date('national_id_expiry')->nullable()->after('communication_consent');
            }
            
            // Language & Dark mode for students
            if (!Schema::hasColumn('students', 'ui_language')) {
                $table->string('ui_language', 5)->default('ar')->after('national_id_expiry');
            }
            if (!Schema::hasColumn('students', 'dark_mode')) {
                $table->boolean('dark_mode')->default(false)->after('ui_language');
            }
        });

        // Feature 63: Address History
        if (!Schema::hasTable('student_address_histories')) {
            Schema::create('student_address_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained()->cascadeOnDelete();
                $table->text('address');
                $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        // Feature 72: Document Versioning & Feature 71: Expiry
        Schema::table('student_documents', function (Blueprint $table) {
            if (!Schema::hasColumn('student_documents', 'version')) {
                $table->unsignedInteger('version')->default(1)->after('status');
            }
            if (!Schema::hasColumn('student_documents', 'parent_document_id')) {
                $table->unsignedBigInteger('parent_document_id')->nullable()->after('version');
            }
            if (!Schema::hasColumn('student_documents', 'expiry_date')) {
                $table->date('expiry_date')->nullable()->after('parent_document_id');
            }
            if (!Schema::hasColumn('student_documents', 'tags')) {
                $table->json('tags')->nullable()->after('expiry_date');
            }
            if (!Schema::hasColumn('student_documents', 'original_filename')) {
                $table->string('original_filename')->nullable()->after('tags');
            }
        });

        // Feature 73: Required Documents Config
        if (!Schema::hasTable('required_document_configs')) {
            Schema::create('required_document_configs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('faculty_id')->nullable()->constrained()->nullOnDelete();
                $table->string('academic_year')->nullable();
                $table->string('document_type');
                $table->boolean('is_required')->default(true);
                $table->timestamps();
            });
        }

        // Feature 77: Document Rejection Templates
        if (!Schema::hasTable('document_rejection_templates')) {
            Schema::create('document_rejection_templates', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('reason');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // Feature 85-86: Request On-Hold, Escalation, Reopen
        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'hold_reason')) {
                $table->string('hold_reason')->nullable()->after('fulfillment_status');
            }
            if (!Schema::hasColumn('payments', 'is_escalated')) {
                $table->boolean('is_escalated')->default(false)->after('hold_reason');
            }
            if (!Schema::hasColumn('payments', 'escalation_reason')) {
                $table->text('escalation_reason')->nullable()->after('is_escalated');
            }
            if (!Schema::hasColumn('payments', 'assigned_to')) {
                $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete()->after('escalation_reason');
            }
            if (!Schema::hasColumn('payments', 'reopen_count')) {
                $table->unsignedSmallInteger('reopen_count')->default(0)->after('assigned_to');
            }
        });

        // Feature 101: Message Templates
        if (!Schema::hasTable('message_templates')) {
            Schema::create('message_templates', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('content');
                $table->string('category')->default('general');
                $table->boolean('is_active')->default(true);
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        // Feature 103: Announcement Read Receipts
        if (!Schema::hasTable('announcement_reads')) {
            Schema::create('announcement_reads', function (Blueprint $table) {
                $table->id();
                $table->foreignId('announcement_id')->constrained()->cascadeOnDelete();
                $table->foreignId('student_id')->constrained()->cascadeOnDelete();
                $table->timestamp('seen_at');
                $table->unique(['announcement_id', 'student_id']);
            });
        }

        // Feature 104-105: Scheduled & Pinned Announcements
        Schema::table('announcements', function (Blueprint $table) {
            if (!Schema::hasColumn('announcements', 'publish_at')) {
                $table->timestamp('publish_at')->nullable()->after('is_published');
            }
            if (!Schema::hasColumn('announcements', 'is_pinned')) {
                $table->boolean('is_pinned')->default(false)->after('publish_at');
            }
            if (!Schema::hasColumn('announcements', 'target_audience')) {
                $table->string('target_audience')->default('all')->after('is_pinned');
            }
        });

        // Feature 107: Surveys
        if (!Schema::hasTable('surveys')) {
            Schema::create('surveys', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->json('questions');
                $table->boolean('is_active')->default(true);
                $table->timestamp('expires_at')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('survey_responses')) {
            Schema::create('survey_responses', function (Blueprint $table) {
                $table->id();
                $table->foreignId('survey_id')->constrained()->cascadeOnDelete();
                $table->foreignId('student_id')->constrained()->cascadeOnDelete();
                $table->json('answers');
                $table->timestamps();
                $table->unique(['survey_id', 'student_id']);
            });
        }

        // Feature 111-112: Academic Years & Semesters
        if (!Schema::hasTable('academic_years')) {
            Schema::create('academic_years', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->date('start_date');
                $table->date('end_date');
                $table->boolean('is_current')->default(false);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('semesters')) {
            Schema::create('semesters', function (Blueprint $table) {
                $table->id();
                $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
                $table->string('name');
                $table->string('type')->default('first');
                $table->date('start_date');
                $table->date('end_date');
                $table->boolean('is_active')->default(false);
                $table->timestamps();
            });
        }

        // Feature 118: Campuses
        if (!Schema::hasTable('campuses')) {
            Schema::create('campuses', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code')->unique();
                $table->text('address')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // Feature 116: Feature Flags
        if (!Schema::hasTable('feature_flags')) {
            Schema::create('feature_flags', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->string('label');
                $table->boolean('is_enabled')->default(false);
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        // Feature 106: Alert Banners
        if (!Schema::hasTable('alert_banners')) {
            Schema::create('alert_banners', function (Blueprint $table) {
                $table->id();
                $table->string('message');
                $table->string('type')->default('info');
                $table->string('target_audience')->default('all');
                $table->boolean('is_active')->default(true);
                $table->timestamp('expires_at')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        // Feature 134: Import Batches
        if (!Schema::hasTable('import_batches')) {
            Schema::create('import_batches', function (Blueprint $table) {
                $table->id();
                $table->string('type')->default('students');
                $table->integer('imported')->default(0);
                $table->integer('updated')->default(0);
                $table->integer('skipped')->default(0);
                $table->json('errors')->nullable();
                $table->foreignId('imported_by')->nullable()->constrained('users')->nullOnDelete();
                $table->boolean('rolled_back')->default(false);
                $table->timestamps();
            });
        }

        // Feature 94: Approval Workflows
        if (!Schema::hasTable('approval_workflows')) {
            Schema::create('approval_workflows', function (Blueprint $table) {
                $table->id();
                $table->foreignId('payment_id')->constrained()->cascadeOnDelete();
                $table->unsignedTinyInteger('level')->default(1);
                $table->foreignId('approver_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('status')->default('pending');
                $table->text('notes')->nullable();
                $table->timestamp('decided_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('approval_workflows');
        Schema::dropIfExists('import_batches');
        Schema::dropIfExists('alert_banners');
        Schema::dropIfExists('feature_flags');
        Schema::dropIfExists('campuses');
        Schema::dropIfExists('semesters');
        Schema::dropIfExists('academic_years');
        Schema::dropIfExists('survey_responses');
        Schema::dropIfExists('surveys');
        
        Schema::table('announcements', function (Blueprint $table) {
            if (Schema::hasColumn('announcements', 'target_audience')) {
                $table->dropColumn(['publish_at', 'is_pinned', 'target_audience']);
            }
        });
        
        Schema::dropIfExists('announcement_reads');
        Schema::dropIfExists('message_templates');
        
        Schema::table('payments', function (Blueprint $table) {
            if (Schema::hasColumn('payments', 'reopen_count')) {
                $table->dropForeign(['assigned_to']);
                $table->dropColumn(['hold_reason', 'is_escalated', 'escalation_reason', 'assigned_to', 'reopen_count']);
            }
        });
        
        Schema::dropIfExists('document_rejection_templates');
        Schema::dropIfExists('required_document_configs');
        
        Schema::table('student_documents', function (Blueprint $table) {
            if (Schema::hasColumn('student_documents', 'original_filename')) {
                $table->dropColumn(['version', 'parent_document_id', 'expiry_date', 'tags', 'original_filename']);
            }
        });
        
        Schema::dropIfExists('student_address_histories');
        
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'dark_mode')) {
                $table->dropColumn([
                    'emergency_contact_name', 'emergency_contact_relation', 'emergency_contact_phone',
                    'guardian_name', 'guardian_phone', 'guardian_relation',
                    'phone_verified', 'email_verified', 'medical_notes', 'accessibility_needs',
                    'transportation_status', 'housing_status', 'profile_photo', 'photo_approved',
                    'communication_consent', 'national_id_expiry', 'ui_language', 'dark_mode',
                ]);
            }
        });
        
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'notification_preferences')) {
                $table->dropColumn([
                    'dark_mode', 'ui_language', 'favorite_pages', 'saved_views',
                    'recently_viewed_students', 'notification_preferences',
                ]);
            }
        });
    }
};
