<?php

include 'components/connect.php';

// Add admin_reply and reply_read columns to messages table
try {
    $conn->exec("ALTER TABLE `messages` 
                 ADD COLUMN `admin_reply` VARCHAR(1000) NULL DEFAULT NULL,
                 ADD COLUMN `reply_read` TINYINT(1) DEFAULT 0,
                 ADD COLUMN `replied_at` DATETIME NULL DEFAULT NULL");
    
    echo "Migration successful! admin_reply, reply_read, and replied_at columns added to messages table.";
} catch(PDOException $e) {
    echo "Migration failed: " . $e->getMessage();
}

?>
