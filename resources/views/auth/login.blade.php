<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8"/>
  <title>تسجيل الدخول</title>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;800;900&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}"/>
</head>
<body class="login-page">
  <div class="login-card">
    <div class="login-header">
      <div class="shield-icon">🛡️</div>
      <h1>نظام الإشراف الأكاديمي</h1>
      <p>Academic Supervision System</p>
    </div>
    <div style="padding:18px 28px 0;">
      <div class="tabs">
        <button class="tab-btn active" onclick="switchTab('login')">تسجيل الدخول</button>
        <button class="tab-btn" onclick="switchTab('register')">إنشاء حساب</button>
      </div>
    </div>

    {{-- Login --}}
    <div id="tab-login" class="tab-panel active" style="padding:0 28px 10px;">
      <div class="login-body" style="padding:18px 0 0;">
        @if($errors->any())
          <div class="warn" style="margin-bottom:12px;">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login.post') }}">
          @csrf
          <div class="form-group" style="margin-bottom:16px;">
            <label>الرقم الجامعي / اسم المستخدم</label>
            <input type="text" name="university_id" class="form-control" placeholder="أدخل الرقم الجامعي" required/>
          </div>
          <div class="form-group" style="margin-bottom:14px;">
            <label>كلمة المرور</label>
            <div class="password-wrapper">
              <input type="password" id="pw-login" name="password" class="form-control" placeholder="أدخل كلمة المرور" required/>
              <button class="toggle-pw" onclick="togglePw('pw-login',this)" type="button">👁️</button>
            </div>
          </div>
          <div class="checkbox-row" style="margin-bottom:18px;">
            <input type="checkbox" name="remember" id="remember"/>
            <label for="remember">تذكرني</label>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;padding:13px;">تسجيل الدخول</button>
        </form>
      </div>
    </div>

    {{-- Register --}}
    <div id="tab-register" class="tab-panel" style="padding:0 28px 10px;">
      <form method="POST" action="{{ route('register') }}" style="padding:18px 0 0;">
        @csrf
        <div class="form-grid" style="gap:14px;margin-bottom:14px;">
          <div class="form-group">
            <label>الاسم الكامل</label>
            <input type="text" name="name" class="form-control" placeholder="أدخل اسمك الكامل" required/>
          </div>
          <div class="form-group">
            <label>الرقم الجامعي</label>
            <input type="text" name="university_id" class="form-control" placeholder="أدخل الرقم الجامعي" required/>
          </div>
          <div class="form-group">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" placeholder="example@university.edu" required/>
          </div>
          <div class="form-group">
            <label>التخصص</label>
            <input type="text" name="major" class="form-control" placeholder="أدخل التخصص" required/>
          </div>
        </div>
        <div class="form-group" style="margin-bottom:14px;">
          <label>كلمة المرور</label>
          <input type="password" name="password" class="form-control" placeholder="أدخل كلمة المرور" required/>
        </div>
        <div class="form-group" style="margin-bottom:18px;">
          <label>تأكيد كلمة المرور</label>
          <input type="password" name="password_confirmation" class="form-control" placeholder="أعد إدخال كلمة المرور" required/>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;padding:13px;">إنشاء الحساب</button>
      </form>
    </div>
  </div>

  <div class="login-copyright">حقوق النشر © 2026 نظام الإشراف الأكاديمي</div>
  <button class="help-btn">؟</button>
  <script>
    function switchTab(tab){
      document.querySelectorAll('.tab-btn').forEach((b,i)=>b.classList.toggle('active',(i===0&&tab==='login')||(i===1&&tab==='register')));
      document.getElementById('tab-login').classList.toggle('active',tab==='login');
      document.getElementById('tab-register').classList.toggle('active',tab==='register');
    }
    function togglePw(id,btn){const i=document.getElementById(id);i.type=i.type==='password'?'text':'password';btn.textContent=i.type==='password'?'👁️':'🙈';}
  </script>
</body>
</html>
