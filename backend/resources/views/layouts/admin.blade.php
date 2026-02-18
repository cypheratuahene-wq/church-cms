<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Church CMS • Admin</title>
</head>

<body style="margin:0;background:#000;color:#fff;font-family:system-ui;">
  <div style="display:flex;min-height:100vh;">

    <!-- Sidebar -->
    <aside style="width:280px;background:linear-gradient(#16a34a,#000,#000);padding:20px;">
      <div style="font-weight:800;font-size:20px;">
        <span>Church</span> <span style="color:#86efac;">CMS</span>
      </div>
      <div style="opacity:.7;font-size:12px;margin-top:4px;">Admin Console</div>

      <nav style="margin-top:20px;display:grid;gap:8px;">
        <a href="/admin/dashboard" style="padding:12px;border-radius:12px;background:rgba(255,255,255,.06);color:#fff;text-decoration:none;">Dashboard</a>
        <a href="/admin/members" style="padding:12px;border-radius:12px;color:#fff;text-decoration:none;">Members</a>
        <a href="/admin/visitors" style="padding:12px;border-radius:12px;color:#fff;text-decoration:none;">Visitors</a>
        <a href="/admin/attendance" style="padding:12px;border-radius:12px;color:#fff;text-decoration:none;">Attendance</a>
        <a href="/admin/finance" style="padding:12px;border-radius:12px;color:#fff;text-decoration:none;">Finance</a>
        <a href="/admin/bulk-sms" style="padding:12px;border-radius:12px;color:#fff;text-decoration:none;">Bulk Sms</a>
        <a href="/admin/equipment" style="padding:12px;border-radius:12px;color:#fff;text-decoration:none;">Equipment</a>
        <a href="/admin/reports" style="padding:12px;border-radius:12px;color:#fff;text-decoration:none;">Report</a>
        <a href="/admin/settings" style="padding:12px;border-radius:12px;color:#fff;text-decoration:none;">Settings</a>
        <a href="/admin/cluster-follow-up" style="padding:12px;border-radius:12px;color:#fff;text-decoration:none;">Cluster follow-up</a>
      </nav>

      <div style="margin-top:20px;border-top:1px solid rgba(255,255,255,.1);padding-top:12px;font-size:12px;opacity:.7;">
        Secure Admin • v0.1
      </div>
    </aside>

    <!-- Main -->
    <div style="flex:1;">
      <header style="padding:16px 20px;border-bottom:1px solid rgba(255,255,255,.1);background:rgba(0,0,0,.6);">
        <div style="display:flex;justify-content:space-between;align-items:center;">
          <div style="opacity:.8;">Admin Panel</div>
          <button style="background:rgba(255,255,255,.08);border:0;color:#fff;padding:10px 14px;border-radius:12px;">
            Logout
          </button>
        </div>
      </header>

      <main style="padding:20px;">
        @yield('content')
      </main>
    </div>

  </div>
</body>
</html>
