<?php
session_start();
include 'db_connection.php';

// Restrict to admins only
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: auth.html');
    exit();
}

// Ensure comments table exists
$conn->query("CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    note_id INT NOT NULL,
    rating TINYINT NULL,
    comment TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $del_id = (int)$_POST['delete_id'];
    if ($del_id > 0) {
        $del = $conn->prepare("DELETE FROM comments WHERE id = ?");
        $del->bind_param('i', $del_id);
        $del->execute();
        $del->close();
    }
    header('Location: admin_manage_reviews.php');
    exit();
}

// Fetch all reviews without filters
$sql = "SELECT c.id, c.note_id, c.user_id, c.rating, c.comment, c.created_at,
               n.title AS note_title, u.username AS student_name
        FROM comments c
        LEFT JOIN notes n ON n.id = c.note_id
        LEFT JOIN users u ON u.id = c.user_id
        ORDER BY c.created_at DESC";

$st = $conn->prepare($sql);
$st->execute();
$rows = $st->get_result();
$st->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Reviews - Admin</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    background: #f4f6f9;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
header {
    background: #024950;
    color: #fff;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.container {
    max-width: 1100px;
    margin: 20px auto;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    padding: 20px;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
th, td {
    padding: 10px;
    border-bottom: 1px solid #eee;
    text-align: left;
}
th {
    background: #f9f9f9;
    color: #024950;
}
.stars {
    color: #FFD700;
}
    
.btn {
    background: #024950;
    color: #fff;
    padding: 8px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
.btn.btn-danger {
    background: #c0392b;
}
.export-buttons {
    margin-top: 15px;
}
</style>
</head>
<body>
<header>
    <div><strong>NoteHub</strong></div>
    <nav><a href="admin_dashboard.php" style="color:#fff;">Dashboard</a></nav>
</header>

<div class="container">
    <h2>Manage Reviews</h2>

    

    <div class="export-buttons">
        <button class="btn" onclick="exportPDF()">Export PDF</button>
        <button class="btn" onclick="exportExcel()">Export Excel</button>
    </div>

    <div id="table-container">
        <table id="reviewsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Note</th>
                    <th>User</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($rows && $rows->num_rows > 0): ?>
                    <?php while ($r = $rows->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo (int)$r['id']; ?></td>
                            <td><?php echo htmlspecialchars($r['note_title'] ?? ('#'.$r['note_id'])); ?></td>
                            <td><?php echo htmlspecialchars($r['student_name'] ?? ('#'.$r['user_id'])); ?></td>
                            <td>
                                <?php if (!is_null($r['rating'])): ?>
                                    <span class="stars">
                                    <?php for ($s=1; $s<=5; $s++): ?>
                                        <span style="color:<?php echo $s <= (int)$r['rating'] ? '#FFD700' : '#ccc'; ?>">★</span>
                                    <?php endfor; ?>
                                    </span> (<?php echo (int)$r['rating']; ?>/5)
                                <?php else: ?> - <?php endif; ?>
                            </td>
                            <td><?php echo nl2br(htmlspecialchars($r['comment'] ?? '')); ?></td>
                            <td><?php echo htmlspecialchars($r['created_at']); ?></td>
                            <td>
                                <form method="post" onsubmit="return confirm('Delete this review?');" style="display:inline;">
                                    <input type="hidden" name="delete_id" value="<?php echo (int)$r['id']; ?>">
                                    <button type="submit" class="btn btn-danger"><i class="fa fa-trash"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align:center;">No reviews found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
function exportPDF() {
    const element = document.createElement('div');
    const heading = document.createElement('h2');
    heading.innerText = 'Review Reports';
    heading.style.textAlign = 'center';
    heading.style.marginBottom = '20px';
    heading.style.color = '#024950';
    heading.style.fontFamily = 'Segoe UI';
    element.appendChild(heading);

    const table = document.getElementById('reviewsTable').cloneNode(true);
    table.style.width = '100%';
    table.style.borderCollapse = 'collapse';
    table.querySelectorAll('th, td').forEach(cell => {
        cell.style.border = '1px solid #ddd';
        cell.style.padding = '6px';
    });
    element.appendChild(table);

    html2pdf().from(element).set({
        margin: 10,
        filename: 'review_reports.pdf',
        html2canvas: { scale: 2 },
        jsPDF: { orientation: 'portrait' }
    }).save();
}

function exportExcel() {
    const table = document.getElementById('reviewsTable');
    const wb = XLSX.utils.table_to_book(table, {sheet: "Reviews"});
    XLSX.writeFile(wb, 'review_reports.xlsx');
}
</script>
</body>
</html>

