
<?php
require "database.php";
$sql = "SELECT * FROM posts ORDER BY created_at DESC, id DESC";
$stmt = $pdo->query($sql);

$posts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Catatan</title>
</head>
<body>

    <h1>Manajemen Data Catatan</h1>

    <p>
        <a href="create.php">Tambah Catatan</a>
    </p>

    <?php if (isset($_GET["status"]) && $_GET["status"] === "success"): ?>
        <p>Catatan berhasil disimpan.</p>
    <?php endif; ?>

    <?php if ($posts === []): ?>

        <p>Belum ada catatan. Silakan tambahkan catatan baru.</p>

    <?php else: ?>

        <table border="1" cellpadding="8" cellspacing="0">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Judul</th>
                    <th>Isi Catatan</th>
                    <th>Tanggal Dibuat</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($posts as $index => $post): ?>

                    <tr>
                        <td><?= $index + 1 ?></td>

                        <td>
                            <?= htmlspecialchars($post["title"], ENT_QUOTES, "UTF-8") ?>
                        </td>

                        <td>
                            <?= nl2br(htmlspecialchars($post["content"], ENT_QUOTES, "UTF-8")) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($post["created_at"], ENT_QUOTES, "UTF-8") ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

</body>
</html>
