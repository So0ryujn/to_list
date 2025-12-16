<?php
session_start();
require "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$id_todo = $_GET['id_todo'];

$query = mysqli_query($koneksi, "SELECT * FROM todo WHERE id_todo = '$id_todo'");
$todo = mysqli_fetch_assoc($query);

$category = mysqli_query($koneksi, "SELECT * FROM category");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit TodoList</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body {
    background: #f5f5f5;
}

/* ===== Navbar ===== */
.navbar {
    background: #000;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
}

.navbar a {
    color: #fff;
    text-decoration: none;
    font-weight: bold;
    margin-left: 20px;
}

/* ===== Form Container ===== */
.container {
    display: flex;
    justify-content: center;
    margin-top: 50px;
}

.form-container {
    width: 100%;
    max-width: 500px;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 8px 15px rgba(0,0,0,0.1);
}

.form-container h3 {
    text-align: center;
    margin-bottom: 25px;
}

/* ===== Form ===== */
label {
    font-weight: bold;
    display: block;
    margin-bottom: 6px;
}

input, textarea, select {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    margin-bottom: 18px;
    font-size: 14px;
}

textarea {
    resize: none;
}

/* ===== Button ===== */
button {
    width: 100%;
    padding: 10px;
    background: #0d6efd;
    border: none;
    color: #fff;
    font-size: 15px;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    background: #0b5ed7;
}
</style>
</head>

<body>

<?php require "navbar.php"; ?>

<div class="container">
    <div class="form-container">
        <h3>Edit TodoList</h3>

        <form action="proses_edit.php" method="POST">
            <input type="hidden" name="id_todo" value="<?= $todo['id_todo']; ?>">

            <label>Judul</label>
            <input type="text" name="title" value="<?= $todo['title']; ?>" required>

            <label>Deskripsi</label>
            <textarea name="description" rows="4" required><?= $todo['description']; ?></textarea>

            <label>Kategori</label>
            <select name="id_category" required>
                <?php while($k = mysqli_fetch_assoc($category)) { ?>
                    <option value="<?= $k['id_category']; ?>"
                        <?= $todo['id_category'] == $k['id_category'] ? 'selected' : '' ?>>
                        <?= $k['category']; ?>
                    </option>
                <?php } ?>
            </select>

            <label>Status</label>
            <select name="status" required>
                <option value="Pending" <?= $todo['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Done" <?= $todo['status'] == 'Done' ? 'selected' : '' ?>>Done</option>
            </select>

            <button type="submit">Simpan</button>
        </form>
    </div>
</div>

</body>
</html>
