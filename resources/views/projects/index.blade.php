@extends('layouts.app')
@section('title', 'المشاريع')

@section('content')
  <!-- Add Project Form -->
  <div class="section-card">
    <div class="section-header">إضافة مشروع جديد</div>
    <div class="section-body">
      <form action="{{ route('projects.store') }}" method="POST">
        @csrf

        <div class="form-grid">
          <div class="form-group">
            <label>اسم المشروع</label>
            <input
              type="text"
              name="name"
              class="form-control"
              placeholder="Project Name / أدخل اسم المشروع"
              id="p-name"
              value="{{ old('name') }}"
              required
            />
          </div>

          <div class="form-group">
            <label>اسم الطالب</label>
            <div class="select-wrapper">
              <select class="form-control" name="student_id" id="p-student" required>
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
            <label>نسبة الإنجاز (%)</label>
            <div class="range-wrap">
              <input
                type="range"
                name="progress"
                min="0"
                max="100"
                value="{{ old('progress', 0) }}"
                id="p-progress"
                oninput="document.getElementById('p-progress-val').textContent=this.value+'%'"
              />
              <span class="range-value" id="p-progress-val">{{ old('progress', 0) }}%</span>
            </div>
          </div>

          <div class="form-group">
            <label>تاريخ آخر تحديث</label>
            <input
              type="date"
              name="last_updated"
              class="form-control"
              id="p-date"
              value="{{ old('last_updated', date('Y-m-d')) }}"
              required
            />
          </div>
        </div>

        <div class="form-actions" style="margin-top:16px;">
          <button type="submit" class="btn btn-primary">إضافة مشروع</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Projects Table -->
  <div class="section-card">
    <div class="section-header">جدول متابعة مشاريع التخرج</div>
    <div class="section-body" style="padding:0;">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>اسم المشروع</th>
              <th>اسم الطالب</th>
              <th>نسبة الإنجاز</th>
              <th>آخر تحديث</th>
              <th>الإجراءات</th>
            </tr>
          </thead>
          <tbody id="projects-body">
            @forelse($projects as $project)
              <tr>
                <td><strong>{{ $project->name }}</strong></td>
                <td>{{ $project->student?->name ?? '—' }}</td>
                <td>
                  <div class="progress-wrap" style="width:160px;">
                    <div class="progress-bar" style="width:{{ $project->progress }}%">
                      {{ $project->progress }}%
                    </div>
                  </div>
                </td>
                <td>{{ $project->last_updated?->format('Y-m-d') ?? $project->last_updated }}</td>
                <td>
                  <div class="td-actions">
                    <form action="{{ route('projects.destroy', $project->id) }}" method="POST" style="display:inline;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger" onclick="return confirm('هل أنت متأكد من حذف المشروع؟')">🗑</button>
                    </form>

                    <button class="btn btn-edit" type="button">✏️</button>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" style="text-align:center; padding:20px;">
                  لا توجد مشاريع حاليًا
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection