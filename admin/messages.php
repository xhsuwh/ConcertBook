<?php
require_once '../includes/config.php';
include 'header.php';

// Отметить как прочитанное
if (isset($_GET['read'])) {
    $id = (int)$_GET['read'];
    mysqli_query($connect, "UPDATE messages SET is_read = 1 WHERE id = $id");
    header('Location: messages.php');
    exit;
}

// Удалить сообщение
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($connect, "DELETE FROM messages WHERE id = $id");
    header('Location: messages.php');
    exit;
}

$messages = mysqli_query($connect, "SELECT * FROM messages ORDER BY is_read ASC, id DESC");
?>

<div class="admin-page">
    <div class="container">
        <h1 class="admin-title">Сообщения от пользователей</h1>
        
        <div class="admin-actions">
            <a href="index.php" class="admin-btn" style="background: #999;">← Назад</a>
        </div>
        
        <div class="messages-list">
            <?php while($msg = mysqli_fetch_assoc($messages)): ?>
            <div class="message-card <?= $msg['is_read'] ? 'read' : 'unread' ?>">
                <div class="message-header">
                    <span class="message-from">От: <?= htmlspecialchars($msg['name']) ?> (<?= htmlspecialchars($msg['email']) ?>)</span>
                    <span class="message-date"><?= date('d.m.Y H:i', strtotime($msg['created_at'])) ?></span>
                </div>
                <div class="message-subject">
                    <strong>Тема:</strong> <?= htmlspecialchars($msg['subject']) ?>
                </div>
                <?php if($msg['phone']): ?>
                    <div class="message-phone">📞 <?= htmlspecialchars($msg['phone']) ?></div>
                <?php endif; ?>
                <div class="message-body">
                    <?= nl2br(htmlspecialchars($msg['message'])) ?>
                </div>
                <div class="message-actions">
                    <?php if(!$msg['is_read']): ?>
                        <a href="?read=<?= $msg['id'] ?>" class="mark-read-btn">✓ Отметить прочитанным</a>
                    <?php endif; ?>
                    <a href="?delete=<?= $msg['id'] ?>" class="delete-msg-btn" onclick="return confirm('Удалить сообщение?')">🗑 Удалить</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>