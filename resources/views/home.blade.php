@extends('layouts.app')
@section('title', 'الرئيسية')
@section('content')
<div class="stats-grid">
  <div class="stat-card"><div class="stat-icon">📚</div><div class="stat-label">إجمالي الطلاب</div><div class="stat-value blue">{{ $studentsCount }}</div></div>
  <div class="stat-card"><div class="stat-icon">👨‍🏫</div><div class="stat-label">إجمالي المشرفين</div><div class="stat-value green">{{ $supervisorsCount }}</div></div>
  <div class="stat-card"><div class="stat-icon">✅</div><div class="stat-label">المشاريع المكتملة</div><div class="stat-value cyan">{{ $completedProjects }}</div></div>
  <div class="stat-card"><div class="stat-icon">🔔</div><div class="stat-label">التنبيهات</div><div class="stat-value orange">{{ $alertsCount }}</div></div>
</div>
<div class="section-card">
  <div class="section-header">التنبيهات والملاحظات الأكاديمية</div>
  <div class="section-body">
    @forelse($alerts as $alert)
    <div class="alert-item {{ $alert->type }}">
      <div class="alert-content">
        <div class="alert-top">
          <span class="alert-name">{{ $alert->student->name }}</span>
          <span class="badge badge-{{ $alert->type }}">{{ $alert->type_label }}</span>
        </div>
        <div class="alert-msg">{{ $alert->message }}</div>
        <span class="alert-date">{{ $alert->alert_date->format('Y-m-d') }}</span>
      </div>
    </div>
    @empty
    <p style="text-align:center;color:#aaa;padding:20px;">لا توجد تنبيهات</p>
    @endforelse
  </div>
</div>
@endsection