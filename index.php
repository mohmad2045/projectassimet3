<?php
$host = 'localhost';
$dbname = 'university_db';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}

$createTableQuery = "
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        department VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
";
$conn->exec($createTableQuery);

$checkDataQuery = "SELECT COUNT(*) FROM users";
$count = $conn->query($checkDataQuery)->fetchColumn();
if ($count == 0) {
    $insertDataQuery = "
        INSERT INTO users (name, email, department) VALUES
        ('أحمد محمد', 'ahmed@example.com', 'علوم الحاسوب'),
        ('سارة علي', 'sara@example.com', 'وسائط متعددة'),
        ('محمد خالد', 'mohamed@example.com', 'تطوير الويب'),
        ('فاطمة حسن', 'fatima@example.com', 'تصميم جرافيك'),
        ('عمر ياسر', 'omar@example.com', 'أمن المعلومات')
    ";
    $conn->exec($insertDataQuery);
}

$results = [];
$searchTerm = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['search'])) {
    $searchTerm = trim($_POST['search_term']);
    
    if (!empty($searchTerm)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE name LIKE :search_term");
        $searchPattern = "%" . $searchTerm . "%";
        $stmt->bindParam(':search_term', $searchPattern, PDO::PARAM_STR);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title></title>
</head>
<body>
 
    
    <h2>بحث عن المستخدمين</h2>
    
    <form method="POST" action="">
        <label for="search_term">اسم المستخدم:</label><br>
        <input type="text" id="search_term" name="search_term" value="<?php echo htmlspecialchars($searchTerm); ?>" required>
        <br><br>
        <input type="submit" name="search" value="بحث">
    </form>
    
    <hr>
    
    <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
        <h3>نتائج البحث لـ: "<?php echo htmlspecialchars($searchTerm); ?>"</h3>
        
        <?php if (count($results) > 0): ?>
            <table border="1" cellpadding="8" cellspacing="0">
                <tr>
                    <th>ID</th>
                    <th>الاسم</th>
                    <th>البريد الإلكتروني</th>
                    <th>القسم</th>
                    <th>تاريخ الإضافة</th>
                </tr>
                <?php foreach ($results as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['department']); ?></td>
                    <td><?php echo $user['created_at']; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <p>عدد النتائج: <?php echo count($results); ?></p>
        <?php else: ?>
            <p>لا توجد نتائج للبحث</p>
        <?php endif; ?>
    <?php endif; ?>
    
    <hr>
    
    <h3>تعليمات الاختبار:</h3>
    <ol>
        <li>بحث طبيعي: اكتب "أحمد" أو "سارة"</li>
        <li>بحث SQL Injection جرب: <code>' OR '1'='1</code></li>
    </ol>
</body>
</html>