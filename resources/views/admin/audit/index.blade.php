@extends('layouts.app')

@section('title', 'سجل العمليات الإدارية')
@section('page-heading', 'سجل العمليات الإدارية')
@section('user-name', auth()->user()->name)

@php
    $actionMap = [
        'Create Student'                 => ['إضافة طالب',               'success',   'person-plus-fill'],
        'Update Student Status'          => ['تعديل حالة طالب',          'warning',   'arrow-repeat'],
        'Add Student Note'               => ['ملاحظة داخلية',            'info',      'chat-left-text-fill'],
        'Verify Document'                => ['قبول مستند',               'success',   'file-earmark-check-fill'],
        'Reject Document'                => ['رفض مستند',                'danger',    'file-earmark-x-fill'],
        'Approve Sensitive Data Request' => ['اعتماد بيانات حساسة',      'success',   'shield-check'],
        'Reject Sensitive Data Request'  => ['رفض بيانات حساسة',         'danger',    'shield-x'],
        'Import Students CSV'            => ['استيراد طلاب CSV',         'primary',   'upload'],
        'Bulk Activate Students'         => ['تفعيل جماعي للطلاب',       'success',   'people-fill'],
        'Bulk Suspend Students'          => ['تعليق جماعي للطلاب',       'danger',    'people-fill'],
        'Bulk Graduate Students'         => ['تخرج جماعي',               'secondary', 'mortarboard-fill'],
        'Bulk Delete Students'           => ['حذف جماعي للطلاب',         'danger',    'trash3-fill'],
        'Create Employee'                => ['إضافة موظف',               'success',   'person-badge-fill'],
        'Update Employee'                => ['تعديل بيانات موظف',         'warning',   'pencil-square'],
        'Delete Employee'                => ['حذف موظف',                 'danger',    'person-dash-fill'],
        'Activate Employee'              => ['تفعيل حساب موظف',          'success',   'toggle-on'],
        'Deactivate Employee'            => ['تعطيل حساب موظف',          'danger',    'toggle-off'],
        'Create Service'                 => ['إضافة خدمة',               'success',   'plus-circle-fill'],
        'Update Service'                 => ['تعديل خدمة',               'warning',   'gear-fill'],
        'Activate Service'               => ['تفعيل خدمة',               'success',   'play-circle-fill'],
        'Pause Service'                  => ['إيقاف خدمة',               'secondary', 'pause-circle-fill'],
        'Manual Cash Entry'              => ['دفع يدوي نقدي',            'warning',   'cash-coin'],
        'Manual Mark As Paid'            => ['تأكيد دفع يدوي',           'success',   'check-circle-fill'],
        'Approve Refund'                 => ['موافقة استرداد',            'success',   'arrow-counterclockwise'],
        'Process Refund'                 => ['تنفيذ استرداد',             'warning',   'currency-dollar'],
        'Request Refund'                 => ['طلب استرداد',              'info',      'arrow-return-left'],
        'Cancel Payment'                 => ['إلغاء عملية دفع',           'danger',    'x-circle-fill'],
        'Create Tuition Config'          => ['إضافة إعداد رسوم',         'success',   'cash-stack'],
        'Delete Tuition Config'          => ['حذف إعداد رسوم',           'danger',    'trash3-fill'],
        'Update System Settings'         => ['تعديل إعدادات النظام',      'warning',   'sliders'],
        'Export Payments CSV'            => ['تصدير مدفوعات CSV',        'primary',   'download'],
        'Export Students CSV'            => ['تصدير طلاب CSV',           'primary',   'download'],
        'Export Daily Settlement'        => ['تصدير تسوية يومية',        'primary',   'download'],
    ];

    $roleLabels = [
        'super_admin'       => 'مدير النظام',
        'admin'             => 'مشرف',
        'financial_affairs' => 'شئون مالية',
        'student_affairs'   => 'شئون طلاب',
        'graduate_affairs'  => 'شئون خريجين',
    ];

    $totalAll     = \App\Models\AuditLog::count();
    $totalToday   = \App\Models\AuditLog::whereDate('created_at', today())->count();
    $totalWeek    = \App\Models\AuditLog::where('created_at', '>=', now()->subWeek())->count();
    $uniqueActors = \App\Models\AuditLog::whereNotNull('user_id')->distinct('user_id')->count('user_id');
@endphp

@section('content')
<style>
/* ── Stats ───────────────────────────────── */
.a-stats { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:22px; }
.a-stat  { background:#fff; border-radius:14px; padding:16px 18px;
           border:1px solid #e8edf6; box-shadow:0 2px 6px rgba(15,23,42,.04); }
.a-stat .n { font-size:1.6rem; font-weight:800; color:#0f172a; line-height:1; }
.a-stat .l { font-size:.73rem; color:#94a3b8; margin-top:5px; }
@media(max-width:640px){ .a-stats{ grid-template-columns:repeat(2,1fr); } }

/* ── Filter bar ──────────────────────────── */
.a-filter { background:#fff; border-radius:14px; border:1px solid #e8edf6; padding:18px 22px; margin-bottom:18px; }

/* ── Table wrapper ───────────────────────── */
.a-wrap { background:#fff; border-radius:16px; border:1px solid #e8edf6;
          box-shadow:0 4px 16px rgba(15,23,42,.05); overflow:hidden; }

.a-wrap table { border-collapse:collapse; width:100%; }

.a-wrap thead th {
    background:#f8fafc; color:#64748b; font-size:.72rem; font-weight:700;
    text-transform:uppercase; letter-spacing:.06em;
    padding:12px 16px; border-bottom:2px solid #e2e8f0; white-space:nowrap;
}
.a-wrap tbody tr { border-bottom:1px solid #f1f5f9; transition:background .1s; }
.a-wrap tbody tr:last-child { border-bottom:none; }
.a-wrap tbody tr:hover { background:#fafbfd; }
.a-wrap tbody td { padding:13px 16px; vertical-align:top; }

/* ── Action badge ────────────────────────── */
.ab { display:inline-flex; align-items:center; gap:5px;
      padding:4px 10px; border-radius:20px; font-size:.74rem; font-weight:600; white-space:nowrap; }
.ab-success  { background:#dcfce7; color:#16a34a; }
.ab-danger   { background:#fee2e2; color:#dc2626; }
.ab-warning  { background:#fef9c3; color:#ca8a04; }
.ab-primary  { background:#dbeafe; color:#2563eb; }
.ab-info     { background:#e0f2fe; color:#0369a1; }
.ab-secondary{ background:#f1f5f9; color:#64748b; }

/* ── Diff column ─────────────────────────── */
.diff-col { font-size:.72rem; line-height:2; min-width:200px; }

/* changed key label */
.dk { display:inline-block; color:#64748b; font-family:'Courier New',monospace;
      font-size:.68rem; margin-bottom:1px; }
/* old value pill */
.dv-old { display:inline-block; background:#fef2f2; color:#b91c1c;
          border-radius:6px; padding:1px 7px; font-family:'Courier New',monospace;
          font-size:.7rem; word-break:break-all; }
/* new value pill */
.dv-new { display:inline-block; background:#f0fdf4; color:#15803d;
          border-radius:6px; padding:1px 7px; font-family:'Courier New',monospace;
          font-size:.7rem; word-break:break-all; }
/* arrow between old→new */
.darrow { color:#cbd5e1; font-size:.65rem; margin:0 3px; }

/* each changed field row */
.drow { display:flex; align-items:center; gap:4px; flex-wrap:wrap; padding:2px 0;
        border-bottom:1px dashed #f1f5f9; }
.drow:last-child { border-bottom:none; }

/* collapse: show first 3 rows */
.diff-col.collapsed .drow:nth-child(n+4) { display:none; }

/* "no changes" / pure create / pure delete */
.d-info { font-size:.72rem; color:#94a3b8; font-style:italic; }

/* expand button */
.tog { background:none; border:none; padding:0; margin-top:4px;
       font-size:.68rem; color:#3b82f6; cursor:pointer;
       display:inline-flex; align-items:center; gap:3px; }
.tog:hover { text-decoration:underline; }

/* ── User cell ───────────────────────────── */
.uc-name { font-weight:700; font-size:.84rem; color:#1e293b; }
.uc-role { font-size:.68rem; color:#94a3b8; margin-top:1px; }

/* ── Time cell ───────────────────────────── */
.tc-d { font-weight:600; font-size:.77rem; color:#475569; }
.tc-t { font-size:.71rem; color:#94a3b8; }
.tc-a { font-size:.65rem; color:#c0c9d8; margin-top:2px; }

/* ── Empty state ─────────────────────────── */
.a-empty { text-align:center; padding:60px 20px; color:#94a3b8; }
.a-empty i { font-size:2.6rem; display:block; margin-bottom:10px; }

/* ════════════════════════════════════════════
   PAGINATION — matches site's dark-navy theme
   ════════════════════════════════════════════ */
.a-pager { padding:16px 20px; border-top:1px solid #f1f5f9;
           display:flex; align-items:center; justify-content:space-between;
           flex-wrap:wrap; gap:12px; }

.a-pager .page-info { font-size:.78rem; color:#94a3b8; }

/* override Laravel's default Bootstrap pagination */
.a-pager nav .pagination {
    margin:0; gap:4px; flex-wrap:wrap;
}
.a-pager nav .pagination .page-item .page-link {
    border:1.5px solid #e2e8f0;
    border-radius:9px !important;
    padding:6px 13px;
    font-size:.78rem;
    font-weight:600;
    font-family:'Tajawal',sans-serif;
    color:#475569;
    background:#fff;
    transition:all .15s;
    line-height:1.4;
    min-width:36px;
    text-align:center;
}
.a-pager nav .pagination .page-item .page-link:hover {
    background:#0f172a;
    border-color:#0f172a;
    color:#fff;
}
.a-pager nav .pagination .page-item.active .page-link {
    background:#0f172a;
    border-color:#0f172a;
    color:#fff;
    box-shadow:0 2px 8px rgba(15,23,42,.25);
}
.a-pager nav .pagination .page-item.disabled .page-link {
    background:#f8fafc;
    border-color:#e8edf6;
    color:#c4cdd8;
    cursor:default;
}
/* hide the ugly "..." span gap */
.a-pager nav .pagination .page-item span.page-link {
    background:#f8fafc; border-color:#e8edf6; color:#94a3b8; cursor:default;
}
</style>

{{-- Stats --}}
<div class="a-stats">
    <div class="a-stat">
        <div class="n">{{ number_format($totalAll) }}</div>
        <div class="l"><i class="bi bi-journal-text me-1"></i>إجمالي العمليات</div>
    </div>
    <div class="a-stat">
        <div class="n text-primary">{{ number_format($totalToday) }}</div>
        <div class="l"><i class="bi bi-calendar-day me-1"></i>عمليات اليوم</div>
    </div>
    <div class="a-stat">
        <div class="n" style="color:#ca8a04;">{{ number_format($totalWeek) }}</div>
        <div class="l"><i class="bi bi-calendar-week me-1"></i>عمليات الأسبوع</div>
    </div>
    <div class="a-stat">
        <div class="n text-success">{{ number_format($uniqueActors) }}</div>
        <div class="l"><i class="bi bi-people-fill me-1"></i>موظفون نشطون</div>
    </div>
</div>

{{-- Filters --}}
<div class="a-filter">
    <form action="{{ route('admin.audit.index') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label fw-semibold small text-muted mb-1">نوع العملية</label>
            <input type="text" name="action" class="form-control" value="{{ request('action') }}" placeholder="مثال: Update Service">
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold small text-muted mb-1">الموظف</label>
            <select name="user_id" class="form-select">
                <option value="">الكل</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ request('user_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label fw-semibold small text-muted mb-1">من</label>
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label fw-semibold small text-muted mb-1">إلى</label>
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">
                <i class="bi bi-funnel-fill me-1"></i> بحث
            </button>
            @if(request()->hasAny(['action','user_id','date_from','date_to']))
                <a href="{{ route('admin.audit.index') }}" class="btn btn-outline-secondary px-3" title="مسح الفلتر">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Table --}}
<div class="a-wrap">

    {{-- Card header --}}
    <div class="px-4 py-3 d-flex align-items-center justify-content-between border-bottom">
        <div>
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-journal-text me-2 text-primary"></i>سجل التعديلات والعمليات
            </h5>
            <p class="text-muted small mb-0 mt-1">{{ number_format($logs->total()) }} عملية مسجلة</p>
        </div>
        <span style="background:#f1f5f9;color:#475569;border-radius:10px;
                     padding:5px 14px;font-size:.78rem;font-weight:600;">
            صفحة {{ $logs->currentPage() }} / {{ $logs->lastPage() }}
        </span>
    </div>

    {{-- Scrollable table --}}
    <div class="table-responsive">
        <table style="min-width:820px;">
            <thead>
                <tr>
                    <th style="width:48px">#</th>
                    <th style="width:165px">الموظف</th>
                    <th style="width:185px">نوع العملية</th>
                    <th>قبل التعديل</th>
                    <th>بعد التعديل</th>
                    <th style="width:110px">التاريخ</th>
                </tr>
            </thead>
            <tbody>
            @forelse($logs as $log)
                @php
                    [$label, $color, $icon] = $actionMap[$log->action]
                        ?? [$log->action, 'secondary', 'activity'];

                    $old = $log->old_values ?? [];
                    $new = $log->new_values ?? [];

                    /*
                     * Build the "changed fields only" diff:
                     * - If both old & new exist → show only keys where value differs
                     * - If only old  → it's a Delete → show all old fields
                     * - If only new  → it's a Create → show all new fields
                     * - If neither   → nothing to show
                     */
                    $changedKeys = [];
                    if (!empty($old) && !empty($new)) {
                        // find keys that changed (or are new in $new, or removed)
                        $allKeys = array_unique(array_merge(array_keys($old), array_keys($new)));
                        foreach ($allKeys as $k) {
                            $ov = isset($old[$k]) ? (is_array($old[$k]) ? json_encode($old[$k], JSON_UNESCAPED_UNICODE) : (string)$old[$k]) : null;
                            $nv = isset($new[$k]) ? (is_array($new[$k]) ? json_encode($new[$k], JSON_UNESCAPED_UNICODE) : (string)$new[$k]) : null;
                            if ($ov !== $nv) {
                                $changedKeys[] = ['key' => $k, 'old' => $ov, 'new' => $nv];
                            }
                        }
                    } elseif (!empty($old)) {
                        foreach ($old as $k => $v) {
                            $changedKeys[] = ['key' => $k, 'old' => is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (string)$v, 'new' => null];
                        }
                    } elseif (!empty($new)) {
                        foreach ($new as $k => $v) {
                            $changedKeys[] = ['key' => $k, 'old' => null, 'new' => is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (string)$v];
                        }
                    }

                    $count  = count($changedKeys);
                    $uid    = $log->id;
                @endphp
                <tr>
                    {{-- ID --}}
                    <td class="text-muted" style="font-size:.75rem;font-weight:600;">{{ $uid }}</td>

                    {{-- User --}}
                    <td>
                        @if($log->user)
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:28px;height:28px;border-radius:50%;background:rgba(15,23,42,.08);
                                            color:#0f172a;display:flex;align-items:center;justify-content:center;
                                            font-size:.78rem;flex-shrink:0;">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <div>
                                    <div class="uc-name">{{ $log->user->name }}</div>
                                    <div class="uc-role">{{ $roleLabels[$log->user->role] ?? $log->user->role }}</div>
                                </div>
                            </div>
                        @else
                            <span class="text-muted small"><i class="bi bi-robot me-1"></i>النظام</span>
                        @endif
                    </td>

                    {{-- Action --}}
                    <td>
                        <span class="ab ab-{{ $color }}">
                            <i class="bi bi-{{ $icon }}"></i>{{ $label }}
                        </span>
                    </td>

                    {{-- Changed fields — OLD values --}}
                    <td>
                        @if($count)
                            <div class="diff-col {{ $count > 3 ? 'collapsed' : '' }}" id="old-{{ $uid }}">
                                @foreach($changedKeys as $ch)
                                    <div class="drow">
                                        <span class="dk">{{ $ch['key'] }}</span>
                                        @if($ch['old'] !== null)
                                            <span class="dv-old">{{ $ch['old'] ?: '—' }}</span>
                                        @else
                                            <span class="d-info">جديد</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            @if($count > 3)
                                <button class="tog" onclick="togDiff('old-{{ $uid }}','new-{{ $uid }}',this,{{ $count }})">
                                    <i class="bi bi-chevron-down"></i> الكل ({{ $count }})
                                </button>
                            @endif
                        @else
                            <span class="d-info">—</span>
                        @endif
                    </td>

                    {{-- Changed fields — NEW values --}}
                    <td>
                        @if($count)
                            <div class="diff-col {{ $count > 3 ? 'collapsed' : '' }}" id="new-{{ $uid }}">
                                @foreach($changedKeys as $ch)
                                    <div class="drow">
                                        <span class="dk">{{ $ch['key'] }}</span>
                                        @if($ch['new'] !== null)
                                            <span class="dv-new">{{ $ch['new'] ?: '—' }}</span>
                                        @else
                                            <span class="d-info">محذوف</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <span class="d-info">—</span>
                        @endif
                    </td>

                    {{-- Time --}}
                    <td>
                        <div class="tc-d">{{ $log->created_at->format('Y/m/d') }}</div>
                        <div class="tc-t">{{ $log->created_at->format('H:i:s') }}</div>
                        <div class="tc-a">{{ $log->created_at->diffForHumans() }}</div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <div class="a-empty">
                            <i class="bi bi-journal-x text-secondary"></i>
                            <p class="fw-semibold mb-1">لا توجد عمليات مسجلة</p>
                            <p class="small mb-0">ستظهر هنا كل العمليات الإدارية فور حدوثها.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($logs->hasPages())
        <div class="a-pager">
            <span class="page-info">
                عرض {{ $logs->firstItem() }}–{{ $logs->lastItem() }}
                من {{ number_format($logs->total()) }} عملية
            </span>
            {{ $logs->links() }}
        </div>
    @endif
</div>

<script>
function togDiff(oldId, newId, btn, total) {
    const oldEl = document.getElementById(oldId);
    const newEl = document.getElementById(newId);
    const col   = oldEl.classList.contains('collapsed');
    [oldEl, newEl].forEach(el => {
        if (el) el.classList.toggle('collapsed', !col);
    });
    btn.innerHTML = col
        ? '<i class="bi bi-chevron-up"></i> طي'
        : '<i class="bi bi-chevron-down"></i> الكل (' + total + ')';
}
</script>
@endsection
