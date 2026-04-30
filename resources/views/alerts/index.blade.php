@extends('layouts.app')
@section('title', 'التنبيهات')

@section('content')
  <!-- Add Alert Form -->
  <div class="section-card">
    <div class="section-header">إضافة تنبيه أكاديمي جديد</div>
    <div class="section-body">
      <form action="{{ route('alerts.store') }}" method="POST">
        @csrf

        <div class="form-grid">
          <div class="form-group">
            <label>نوع التنبيه</label>
            <div class="select-wrapper">
              <select class="form-control" name="type" id="a-type" required>
                <option value="warning" {{ old('type') == 'warning' ? 'selected' : '' }}>تنبيه / Warning</option>
                <option value="danger" {{ old('type') == 'danger' ? 'selected' : '' }}>تحذير</option>
                <option value="info" {{ old('type') == 'info' ? 'selected' : '' }}>معلومة</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label>اسم الطالب</label>
            <div class="select-wrapper">
              <select class="form-control" name="student_id" id="a-student" required>
                <option value="">اختر طالب / Select Student</option>
                @foreach($students as $student)
                  <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                    {{ $student->name }}
                  </option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group">
            <label>التاريخ</label>
            <input
              type="date"
              name="alert_date"
              class="form-control"
              id="a-date"
              value="{{ old('alert_date', date('Y-m-d')) }}"
              required
            />
          </div>
        </div>

        <div class="form-group" style="margin-top:14px;">
          <label>رسالة التنبيه</label>
          <textarea
            class="form-control"
            name="message"
            id="a-msg"
            placeholder="اكتب رسالة التنبيه هنا / Write alert message here..."
            required
          >{{ old('message') }}</textarea>
        </div>

        <div class="form-actions" style="margin-top:16px;">
          <button type="submit" class="btn btn-primary">إضافة تنبيه</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Alerts List -->
  <div class="section-card">
    <div class="section-header">التنبيهات والملاحظات الأكاديمية</div>
    <div class="section-body">
      <div id="alerts-list">

        @forelse($alerts as $alert)
          <div class="alert-item {{ $alert->type }}">
            <div class="alert-content">
              <div class="alert-top">
                <span class="alert-name">{{ $alert->student?->name ?? '—' }}</span>
                <span class="badge badge-{{ $alert->type }}">
                  {{ $alert->type_label }}
                </span>
              </div>

              <div class="alert-msg">{{ $alert->message }}</div>

              <span class="alert-date">
                {{ $alert->alert_date?->format('Y-m-d') ?? $alert->alert_date }}
              </span>
            </div>

            <form action="{{ route('alerts.destroy', $alert->id) }}" method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button
                type="submit"
                class="btn-close-alert"
                onclick="return confirm('هل أنت متأكد من حذف التنبيه؟')"
              >
                ✕
              </button>
            </form>
          </div>
        @empty
          <div style="text-align:center; padding:20px;">
            لا توجد تنبيهات حاليًا
          </div>
        @endforelse

      </div>
    </div>
  </div>
@endsection