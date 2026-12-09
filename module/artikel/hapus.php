<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"])) {
    try {
        $db = new Database();
        $db->deleteBarang($_POST["id"]);
    } catch (Throwable $e) {
        error_log($e->getMessage());
    }
}
header("Location: /lab10_php_oop/tugas_integrasi/user/list");
exit;
?>
