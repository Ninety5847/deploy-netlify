<?php
// Helper functions
function h($val) {
    return htmlspecialchars((string)$val, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function upload_image($file, $oldPath = null) {
    if (!isset($file) || !isset($file['error'])) {
        return [true, $oldPath]; // no file
    }
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return [true, $oldPath]; // keep old
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [false, "อัปโหลดไฟล์ไม่สำเร็จ (โค้ดข้อผิดพลาด: {$file['error']})"];
    }

    $allowed = ['jpg','jpeg','png','gif','webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        return [false, "นามสกุลไฟล์ไม่ถูกต้อง (ต้องเป็น: " . implode(', ', $allowed) . ")"];
    }
    if ($file['size'] > 3 * 1024 * 1024) { // 3MB
        return [false, "ขนาดไฟล์เกิน 3MB"];
    }

    $dir = __DIR__ . "/uploads";
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $newName = "drug_" . uniqid() . "." . $ext;
    $target = $dir . "/" . $newName;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return [false, "ย้ายไฟล์ไปยังปลายทางไม่สำเร็จ"];
    }
    // ลบรูปเดิม (ถ้ามี)
    if ($oldPath && file_exists(__DIR__ . "/" . $oldPath)) {
        @unlink(__DIR__ . "/" . $oldPath);
    }
    return [true, "uploads/" . $newName];
}

// ENUM options (ปรับตามค่าจริงในฐานข้อมูลได้)
function get_use_options() {
    return ["ดื่ม", "กลืน", "อม", "ทา", "ฉีด"];
}
function get_kind_options() {
    // ปรับให้ตรงกับ ENUM จริงในฐานข้อมูลของคุณ
    return ["ยาเม็ด", "ยาน้ำ", "ยาฉีด", "ยาอม", "สเปรย์"];
}
?>
