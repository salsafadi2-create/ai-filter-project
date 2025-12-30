<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم الإدارة | AI Filter</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg-color: #f4f7f6;        /* نفس خلفية الطالب المريحة */
            --sidebar-white: #ffffff;
            --admin-blue: #0284c7;      /* أزرق رسمي للأدمن */
            --text-dark: #1e293b;
            --glass-white: rgba(255, 255, 255, 0.6);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: var(--bg-color); display: flex; min-height: 100vh; color: var(--text-dark); }

        /*Sidebar - توحيد التصميم مع الطالب */
        .sidebar {
            width: 260px;
            background: var(--sidebar-white);
            border-left: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            padding: 25px;
            position: fixed;
            height: 100%;
        }

        .logo {
            font-size: 1.4rem;
            font-weight: bold;
            color: var(--admin-blue);
            margin-bottom: 40px;
            display: flex; align-items: center; gap: 10px;
        }

        .menu { list-style: none; }
        .menu li { margin-bottom: 10px; }
        .menu a {
            display: flex; align-items: center; padding: 12px 15px;
            color: #64748b; text-decoration: none; border-radius: 10px; transition: 0.3s;
        }

        .menu a:hover, .menu a.active {
            background: #f0f9ff;
            color: var(--admin-blue);
        }

        /* المحتوى الرئيسي */
        .main-content { margin-right: 260px; padding: 40px; width: 100%; }

        /* كروت الإحصائيات الزجاجية */
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .stat-card {
            background: var(--glass-white);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.4);
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            text-align: center;
        }

        .stat-card i { font-size: 2rem; color: var(--admin-blue); margin-bottom: 15px; }
        .stat-card h3 { font-size: 1.8rem; margin: 5px 0; }
        .stat-card p { color: #64748b; font-size: 0.9rem; }

        /* جدول إدارة المستخدمين */
        .data-section {
            background: white;
            margin-top: 40px;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: right; padding: 15px; color: #94a3b8; border-bottom: 1px solid #f1f5f9; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; }

        .btn-action {
            padding: 5px 12px; border-radius: 6px; border: none; cursor: pointer; font-size: 0.8rem;
        }
        .btn-edit { background: #e0f2fe; color: #0369a1; }
        .btn-delete { background: #fee2e2; color: #991b1b; margin-right: 5px; }

    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="logo"><i class="fas fa-user-shield"></i> لوحة المسؤول</div>
        <ul class="menu">
            <li><a href="{{ url('/#') }}" class="active"><i class="fas fa-chart-pie"></i> الإحصائيات</a></li>
            <li><a href="{{ url('/#') }}"><i class="fas fa-users"></i> إدارة الطلاب</a></li>
            <li><a href="{{ url('/#') }}"><i class="fas fa-file-signature"></i> مراجعة التقارير</a></li>
            <li><a href="{{ url('/#') }}"><i class="fas fa-credit-card"></i> الاشتراكات</a></li>
            <li style="margin-top: 200px;"><a href="index.html" style="color: #ef4444;"><i class="fas fa-power-off"></i> خروج</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <h1>إدارة النظام 🛡️</h1>
        <p style="color: #64748b;">مرحباً بك في وحدة التحكم المركزية</p>

        <div class="admin-stats">
            <div class="stat-card">
                <i class="fas fa-user-graduate"></i>
                <p>إجمالي الطلاب</p>
                <h3>1,240</h3>
            </div>
            <div class="stat-card">
                <i class="fas fa-search"></i>
                <p>عمليات الفحص</p>
                <h3>5,672</h3>
            </div>
            <div class="stat-card">
                <i class="fas fa-exclamation-triangle"></i>
                <p>حالات مشبوهة</p>
                <h3 style="color: #ef4444;">12</h3>
            </div>
            <div class="stat-card">
                <i class="fas fa-wallet"></i>
                <p>إجمالي الأرباح</p>
                <h3>$4,200</h3>
            </div>
        </div>

        <div class="data-section">
            <h2>أحدث الطلاب المسجلين</h2>
            <table>
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>البريد الإلكتروني</th>
                        <th>التاريخ</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>أحمد محمد</td>
                        <td>ahmed@univ.edu</td>
                        <td>2025/12/21</td>
                        <td><span style="color: #16a34a;">نشط</span></td>
                        <td>
                            <button class="btn-action btn-edit">تعديل</button>
                            <button class="btn-action btn-delete">حظر</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
