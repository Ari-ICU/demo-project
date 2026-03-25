<!--
    The View (V in MVC)
    The View only knows 'How to show stuff'.
    It uses variables like $title, $students, and $msg passed from the controller.
-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? "Student Management" ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #fcfcfc; color: #111; display:flex; justify-content:center; align-items:center; min-height:100vh; padding: 20px; }
        .card { max-width: 400px; width:100%; margin: 0 auto; background: #fff; padding: 24px; border-radius: 16px; border: 1px solid #eee; box-shadow: 0 10px 40px rgba(0,0,0,0.04); }
        h2 { margin: 0 0 4px; font-size: 1.4rem; color: #111; }
        p { margin: 0 0 20px; font-size: 0.85rem; color: #888; }
        .alert { padding: 12px; border-radius: 8px; font-size: 13px; font-weight: 600; margin-bottom: 15px; }
        .ok { background: #e6fcf5; color: #0ca678; border: 1px solid #c3fae8; }
        .err { background: #fff5f5; color: #fa5252; border: 1px solid #ffe3e3; }
        form { display: flex; flex-direction: column; gap: 12px; margin-bottom: 24px; }
        input, select { padding: 12px; border: 1px solid #eee; background: #f8f9fa; border-radius: 8px; font-size: 14px; outline: none; transition: 0.2s border; }
        input:focus, select:focus { border: 1px solid #111; }
        button { background: #111; color: #fff; padding: 14px; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 14px; transition: 0.2s; }
        button:hover { background: #333; }
        h3 { margin: 0 0 12px; font-size: 0.8rem; color: #aaa; text-transform: uppercase; letter-spacing: 0.1em; font-weight: 800; }
        .list-container { display: flex; flex-direction: column; gap: 8px; }
        .list-item { background: #fff; padding: 14px; border-radius: 10px; border: 1px solid #f1f1f1; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.01); }
        .student-name { font-weight: 600; color: #222; font-size: 14px; }
        .student-major { font-size: 11px; color: #111; background: #f0f0f0; padding: 3px 10px; border-radius: 100px; font-weight: 700; }
    </style>
</head>
<body>
    <div class="card">
        <!-- Using variables from controller -->
        <h2><?= $title ?></h2>
        <p>Add new students to the database</p>

        <!-- Showing alerts from controller -->
        <?= $msg ?>

        <form method="POST">
            <input name="name" placeholder="Enter Student Name" required>
            <select name="major">
                <option selected>Computer Science</option>
                <option>Business Admin</option>
                <option>Marketing</option>
                <option>Architecture</option>
            </select>
            <button type="submit">Save student record</button>
        </form>

        <h3>Recent Enrolled</h3>
        <div class="list-container">
            <!-- Loop data from Model/Controller -->
            <?php foreach ($students as $s): ?>
                <div class="list-item">
                    <div style="display:flex; flex-direction:column">
                        <span class="student-name"><?= htmlspecialchars($s['name']) ?></span>
                        <span style="font-size:11px; color:#aaa; margin-top:2px"><?= htmlspecialchars($s['major']) ?></span>
                    </div>
                    <!-- ⚖️ Delete Link -->
                    <a href="?action=delete&id=<?= $s['id'] ?>" 
                       onclick="return confirm('Are you sure you want to delete this student?')"
                       style="color:#fa5252; text-decoration:none; font-size:12px; font-weight:700; background:#fff5f5; padding:5px 10px; border-radius:6px; border:1px solid #ffe3e3">
                        Delete
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
