
<?php
require_once __DIR__ . "/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: peserta-form.php");
    exit;
}


$nama = trim($_POST["nama"] ?? "");
$institution = trim($_POST["institution"] ?? "");
$department = trim($_POST["department"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$email = trim($_POST["email"] ?? "");
$event = trim($_POST["event"] ?? "");
$bio = trim($_POST["bio"] ?? "");

if ($nama === "") {
    http_response_code(400);
    exit('Nama peserta wajib diisi. <a href="peserta-form.php">Kembali</a>');
}

if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('Format email tidak valid. <a href="peserta-form.php">Kembali</a>');
}

try {

    $sql = "INSERT INTO peserta
            (nama, institution, department, phone, email, event, bio)
            VALUES
            (:nama, :institution, :department, :phone, :email, :event, :bio)";


    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":nama" => $nama,
        ":institution" => $institution,
        ":department" => $department,
        ":phone" => $phone,
        ":email" => $email,
        ":event" => $event,
        ":bio" => $bio
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Data gagal disimpan. Periksa koneksi database dan tabel peserta.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Berhasil Disimpan - EventCraft</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <main class="main-wrapper" style="max-width:760px; margin:60px auto; padding:24px;">
        <div class="content-body">
            <h1 class="page-title">Data peserta berhasil disimpan!</h1>

            <p>
                <strong><?php echo htmlspecialchars($nama, ENT_QUOTES, "UTF-8"); ?></strong>
                sudah berhasil dimasukkan ke database MySQL.
            </p>

            <p>
                <a class="btn btn-primary" href="peserta-form.php">
        
                </a>
            </p>

            <p>
                <a class="btn btn-secondary" href="eventcraft.php">
                    Kembali ke Dashboard
                </a>
            </p>
        </div>
    </main>
</body>
</html>