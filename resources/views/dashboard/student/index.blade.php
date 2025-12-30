<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم الطالب | AI Filter</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg-color: #f4f7f6;
            --sidebar-color: #ffffff;
            --main-color: #2dd4bf; /* التوركواز الخاص بالطالب */
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }

        body { background-color: var(--bg-color); display: flex; min-height: 100vh; }

        /* القائمة الجانبية - Sidebar */
        .sidebar {
            width: 260px;
            background: var(--sidebar-color);
            border-left: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            padding: 20px;
            position: fixed;
            height: 100%;
        }

        .sidebar .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--main-color);
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-menu { list-style: none; }
        .sidebar-menu li { margin-bottom: 15px; }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: var(--text-dark);
            text-decoration: none;
            border-radius: 10px;
            transition: 0.3s;
        }

        .sidebar-menu a i { margin-left: 10px; width: 20px; }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: #f0fdfa;
            color: var(--main-color);
        }

        /* المحتوى الرئيسي */
        .main-content {
            margin-right: 260px;
            padding: 40px;
            width: 100%;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        /* الكروت السريعة */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .card i { font-size: 2rem; color: var(--main-color); }
        .card-info h3 { font-size: 1.5rem; color: var(--text-dark); }
        .card-info p { color: var(--text-muted); font-size: 0.9rem; }

        /* منطقة رفع الملفات */
        .upload-container {
            background: white;
            border: 2px dashed #cbd5e1;
            border-radius: 20px;
            padding: 50px;
            text-align: center;
            margin-bottom: 40px;
            transition: 0.3s;
        }

        .upload-container:hover { border-color: var(--main-color); background: #f0fdfa; }
        .upload-container i { font-size: 4rem; color: #94a3b8; margin-bottom: 20px; }
        .upload-btn {
            background: var(--main-color);
            color: white;
            padding: 10px 25px;
            border-radius: 10px;
            display: inline-block;
            margin-top: 15px;
            cursor: pointer;
        }

        /* جدول النتائج */
        .recent-table {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }

        .recent-table h2 { margin-bottom: 20px; font-size: 1.2rem; }
        table { width: 100%; border-collapse: collapse; text-align: right; }
        th { padding: 15px; color: var(--text-muted); border-bottom: 1px solid #f1f5f9; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; }

        .badge {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .bg-low { background: #dcfce7; color: #166534; }
        .bg-high { background: #fee2e2; color: #991b1b; }

    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo">
            <i class="fas fa-wand-magic-sparkles"></i> AI Filter
        </div>
        <ul class="sidebar-menu">
            <li><a href="{{ url('/#') }}" class="active"><i class="fas fa-th-large"></i> لوحة التحكم</a></li>
            <li><a href="{{ url('/#') }}"><i class="fas fa-file-upload"></i> فحص جديد</a></li>
            <li><a href="{{ url('/#') }}"><i class="fas fa-history"></i> تقاريري السابقة</a></li>
            <li><a href="{{ url('/#') }}"><i class="fas fa-user-cog"></i> إعدادات الحساب</a></li>
            <li style="margin-top: auto;"><a href="index.html" style="color: #ef4444;"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header-top">
            <h1>مرحباً، يا شهد! 👋</h1>
            <p id="current-date">الاثنين، 22 ديسمبر 2025</p>
        </div>

        <div class="stats-cards">
            <div class="card">
                <i class="fas fa-file-alt"></i>
                <div class="card-info">
                    <h3>12</h3>
                    <p>ملفات مفحوصة</p>
                </div>
            </div>
            <div class="card">
                <i class="fas fa-percentage"></i>
                <div class="card-info">
                    <h3>15%</h3>
                    <p>متوسط الاقتباس</p>
                </div>
            </div>
            <div class="card">
                <i class="fas fa-clock"></i>
                <div class="card-info">
                    <h3>3</h3>
                    <p>فحوصات متبقية اليوم</p>
                </div>
            </div>
        </div>

        <div class="upload-container">
            <i class="fas fa-cloud-upload-alt"></i>
            <h2>ارفع ملفك للفحص الآن</h2>
            <p>اسحب الملف هنا أو اضغط للاختيار (PDF, DOCX)</p>
            <input type="file" id="file-input" hidden>
            <label for="file-input" class="upload-btn">اختر ملفاً</label>
        </div>

        <div class="recent-table">
            <h2>أحدث التقارير</h2>
            <table>
                <thead>
                    <tr>
                        <th>اسم الملف</th>
                        <th>التاريخ</th>
                        <th>نسبة الـ AI</th>
                        <th>الحالة</th>
                        <th>التقرير</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>بحث الذكاء الاصطناعي.pdf</td>
                        <td>2025/12/20</td>
                        <td><span class="badge bg-low">5%</span></td>
                        <td>ناجح</td>
                        <td><a href="{{ url('/#') }}" style="color: var(--main-color);">عرض</a></td>
                    </tr>
                    <tr>
                        <td>مشروع التخرج النهائي.docx</td>
                        <td>2025/12/18</td>
                        <td><span class="badge bg-high">85%</span></td>
                        <td>مشبوه</td>
                        <td><a href="{{ url('/#') }}" style="color: var(--main-color);">عرض</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
