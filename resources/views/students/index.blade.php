@extends('layouts.app')
@section('title', 'الطلاب')
@section('content')
<div class="section-card">
  <div class="section-header">تسجيل طالب جديد</div>
  <div class="section-body">
    <form method="POST" action="{{ route('students.store') }}">
      @csrf
      <div class="form-grid">
        <div class="form-group"><label>الاسم الكامل</label><input type="text" name="name" class="form-control" required/></div>
        <div class="form-group"><label>الرقم الجامعي</label><input type="text" name="university_id" class="form-control" required/></div>
        <div class="form-group"><label>التخصص</label><input type="text" name="major" class="form-control" required/></div>
        <div class="form-group"><label>الخطة الدراسية</label>
          <div class="select-wrapper"><select name="academic_plan" class="form-control" required>
            <option value="بكالوريوس">بكالوريوس</option>
            <option value="ماجستير">ماجستير</option>
            <option value="دكتوراه">دكتوراه</option>
          </select></div>
        </div>
        <div class="form-group"><label>الحالة</label>
          <div class="select-wrapper"><select name="status" class="form-control">
            <option value="نشط">نشط</option>
            <option value="تحت الإشراف">تحت الإشراف</option>
            <option value="متوقف">متوقف</option>
          </select></div>
        </div>
        <div class="form-group"><label>المشرف (اختياري)</label>
          <div class="select-wrapper"><select name="supervisor_id" class="form-control">
            <option value="">اختر مشرف</option>
            @foreach($supervisors as $sup)<option value="{{ $sup->id }}">{{ $sup->name }}</option>@endforeach
          </select></div>
        </div>
      </div>
      <div class="form-actions" style="margin-top:16px;"><button class="btn btn-primary">إضافة طالب</button></div>
    </form>
  </div>
</div>

<div class="section-card">
  <div class="section-header">قائمة الطلاب وحالتهم الدراسية</div>
  <div class="section-body" style="padding:0;">
    <table><thead><tr><th>الاسم</th><th>الرقم الجامعي</th><th>التخصص</th><th>الخطة الدراسية</th><th>الحالة</th><th>المشرف</th><th>الإجراءات</th></tr></thead>
    <tbody>
    @forelse($students as $s)
    <tr>
      <td><strong>{{ $s->name }}</strong></td>
      <td>{{ $s->university_id }}</td>
      <td>{{ $s->major }}</td>
      <td>{{ $s->academic_plan }}</td>
      <td><span class="badge {{ $s->status === 'نشط' ? 'badge-active' : 'badge-supervised' }}">{{ $s->status }}</span></td>
      <td>{{ $s->supervisor?->name ?? '-' }}</td>
      <td><div class="td-actions">
        <form method="POST" action="{{ route('students.destroy', $s) }}" onsubmit="return confirm('هل تريد حذف هذا الطالب؟')">
          @csrf @method('DELETE')
          <button class="btn btn-danger">🗑</button>
        </form>
      </div></td>
    </tr>
    @empty
    <tr><td colspan="7" style="text-align:center;color:#aaa;padding:20px;">لا يوجد طلاب مسجلين</td></tr>
    @endforelse
    </tbody></table>
  </div>
</div>
@endsection
