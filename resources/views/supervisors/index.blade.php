@extends('layouts.app')
@section('title', 'المشرفون')

@section('content')
  <!-- Assign Supervisor -->
  <div class="section-card">
    <div class="section-header">تخصيص مشرف لطالب</div>
    <div class="section-body">
      <form action="{{ route('supervisors.assign') }}" method="POST">
        @csrf

        <div class="form-grid">
          <div class="form-group">
            <label>اختر الطالب</label>
            <div class="select-wrapper">
              <select class="form-control" name="student_id" id="assign-student" required>
                <option value="">اختر طالب</option>
                @foreach($students as $student)
                  <option value="{{ $student->id }}">
                    {{ $student->name }}
                  </option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group">
            <label>اختر المشرف</label>
            <div class="select-wrapper">
              <select class="form-control" name="supervisor_id" id="assign-supervisor" required>
                <option value="">اختر مشرف</option>
                @foreach($supervisors as $supervisor)
                  <option value="{{ $supervisor->id }}">
                    {{ $supervisor->name }}
                  </option>
                @endforeach
              </select>
            </div>
          </div>
        </div>

        <div class="form-actions" style="margin-top:16px;">
          <button type="submit" class="btn btn-primary">تعيين المشرف</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Add Supervisor Form -->
  <div class="section-card">
    <div class="section-header">إضافة مشرف جديد</div>
    <div class="section-body">
      <form action="{{ route('supervisors.store') }}" method="POST">
        @csrf

        <div class="form-grid">
          <div class="form-group">
            <label>اسم المشرف</label>
            <input
              type="text"
              name="name"
              class="form-control"
              placeholder="Supervisor Name / أدخل اسم المشرف"
              id="sup-name"
              value="{{ old('name') }}"
              required
            />
          </div>

          <div class="form-group">
            <label>القسم</label>
            <input
              type="text"
              name="department"
              class="form-control"
              placeholder="Department / أدخل اسم القسم"
              id="sup-dept"
              value="{{ old('department') }}"
              required
            />
          </div>

          <div class="form-group">
            <label>عدد الطلاب</label>
            <input
              type="number"
              name="students_count"
              class="form-control"
              placeholder="."
              id="sup-count"
              min="0"
              value="{{ old('students_count', 0) }}"
            />
          </div>
        </div>

        <div class="form-actions" style="margin-top:16px;">
          <button type="submit" class="btn btn-primary">إضافة مشرف</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Supervisors Table -->
  <div class="section-card">
    <div class="section-header">قائمة المشرفين وتوزيع المهام</div>
    <div class="section-body" style="padding:0;">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>اسم المشرف</th>
              <th>القسم</th>
              <th>عدد الطلاب</th>
              <th>الإجراءات</th>
            </tr>
          </thead>
          <tbody id="supervisors-body">
            @forelse($supervisors as $supervisor)
              <tr>
                <td><strong>{{ $supervisor->name }}</strong></td>
                <td>{{ $supervisor->department }}</td>
                <td>
                  <span class="badge-students">
                    {{ $supervisor->students_count }} طالب
                  </span>
                </td>
                <td>
                  <div class="td-actions">
                    <form action="{{ route('supervisors.destroy', $supervisor->id) }}" method="POST" style="display:inline;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger" onclick="return confirm('هل أنت متأكد من حذف المشرف؟')">🗑</button>
                    </form>

                    <button class="btn btn-edit" type="button">✏️</button>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" style="text-align:center; padding:20px;">
                  لا يوجد مشرفين حاليًا
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection