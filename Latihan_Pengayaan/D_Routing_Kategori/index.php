<?php
$routes = [
    "kategori/index" => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah" => __DIR__ . "/module/kategori/ubah.php"
];
$path = $_SERVER["PATH_INFO"] ?? "/kategori/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "kategori";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Pengayaan D - Routing Kategori</title>
    </head>
    <body>
        <h2>Modul Kategori</h2>
        <nav>
            <a href="/lab10_php_oop/latihan_pengayaan/d_routing_kategori/kategori/index">Daftar Kategori</a>
            <a href="/lab10_php_oop/latihan_pengayaan/d_routing_kategori/kategori/tambah">Tambah Kategori</a>
        </nav>
        <?php if (isset($routes[$routeKey])) { 
            require $routes[$routeKey]; 
            } else { 
                http_response_code(404); 
                echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>"; 
            } 
        ?>
    </body>
</html>
