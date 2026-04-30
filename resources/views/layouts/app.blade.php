<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title', 'نظام الإشراف الأكاديمي')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;700;800;900&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}"/>
</head>
<body>
  <!-- Topbar -->
  <div class="topbar">
    <div class="topbar-brand">
      <div class="logo-icon">🛡️</div>
      <span>نظام الإشراف الأكاديمي</span>
    </div>
    <div class="topbar-actions">
      <button class="icon-btn">🔔</button>
      <form method="POST" action="{{ route('logout') }}" style="display:inline">
        @csrf
        <button type="submit" class="icon-btn" title="تسجيل الخروج">🚪</button>
      </form>
    </div>
  </div>

  <div class="layout">
    <!-- Sidebar -->
    <aside class="sidebar">
      <ul class="sidebar-nav">
        <li><a href="{{ route('home') }}"              class="{{ request()->routeIs('home') ? 'active' : '' }}"><span class="nav-icon">🏠</span><span>الرئيسية</span></a></li>
        <li><a href="{{ route('students.index') }}"    class="{{ request()->routeIs('students.*') ? 'active' : '' }}"><span class="nav-icon">🎓</span><span>الطلاب</span></a></li>
        <li><a href="{{ route('supervisors.index') }}" class="{{ request()->routeIs('supervisors.*') ? 'active' : '' }}"><span class="nav-icon">👨‍🏫</span><span>المشرفون</span></a></li>
        <li><a href="{{ route('projects.index') }}"    class="{{ request()->routeIs('projects.*') ? 'active' : '' }}"><span class="nav-icon">📁</span><span>المشاريع</span></a></li>
        <li><a href="{{ route('alerts.index') }}"      class="{{ request()->routeIs('alerts.*') ? 'active' : '' }}"><span class="nav-icon">🔔</span><span>التنبيهات</span></a></li>
      </ul>
    </aside>

    <div style="flex:1; display:flex; flex-direction:column;">
      <main class="main-content">
        @if(session('success'))
          <div class="note" style="margin-bottom:16px;">✅ {{ session('success') }}</div>
        @endif
        @yield('content')
      </main>
      <footer>حقوق النشر © 2026 نظام الإشراف الأكاديمي</footer>
    </div>
  </div>

  <button class="help-btn">؟</button>
</body>
</html>