<?php
session_start();
include "koneksi.php";

iF(!isset($_SESSION['id_user'])) {
    header("location:login.php");
    exit;
}

if(isset($_GET['category']) && $_GET['category']) {
    $id_category = $_GET['category'];
    $query = mysqli_query($koneksi, "SELECT t.*, c.category AS nama_category
        FROM todo t
        LEFT JOIN category c ON t.id_category = c.id_category 
        WHERE t.id_category = '$id_category'
        ORDER BY t.id_todo DESC");
} else {
    $query = mysqli_query($koneksi, "SELECT t.*, c.category AS nama_category
        FROM todo t
        LEFT JOIN category c ON t.id_category = c.id_category 
        ORDER BY t.id_todo DESC");
}

$sql = "SELECT t.*, c.category AS nama_category
        FROM todo t
        LEFT JOIN category c ON t.id_category = c.id_category 
        WHERE t.id_user = '".$_SESSION['id_user']."'";

if(!empty($_GET['category'])) {
    $sql .= "AND t.id_category = '".$_GET['category']."' ";
}
if(!empty($_GET['status'])) {
    $sql .= "AND t.id_status = '".$_GET['status']."' ";
}
if(!empty($_GET['is_favorite'])) {
    $sql .= "AND t.is_favorite = 1 ";
}

$sql .= "ORDER BY t.id_todo DESC";

$query = mysqli_query($koneksi, $sql);
$category = mysqli_query($koneksi, "SELECT * FROM category")
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        
    </style>
</head>
<body>
    <div class="header">
        <h2>Todolist</h2>

        <form method="get" class="filter-form">
            <label for="">Kategory</label>
            <select name="category" onchange="this.form.submit()">
                <option value=""> Semua </option>
                <?php while($k = mysqli_fetch_assoc($category)) { ?>
                    <option value="<?= $k['category']; ?>"
                    <?= ($_GET['category'] ?? '') == $k['id_category'] ? 'selected' : '' ?>>
                    <?=  $k['category']; ?>
                    </option>
                <?php } ?>
            </select>

            <label for="">Status</label>
            <select name="status" onchange="this.form.submit()">
                <option value="Pending <?= ($_GET['status'] ?? '') == 'pending' ? 'selected' : '' ?>"> Pending </option>
                <option value="Done <?= ($_GET['status'] ?? '') == 'done' ? 'selected' : '' ?>"> Pending </option>
            </select>

            <label for="">Filter Bookmark :</label>
            <select name="is_favorite" onchange="this.form.submit()">
                <option value="1 <?= ($_GET['is_favorite'] ?? '') == '1' ? 'selected' : '' ?>"> ❤️Favorite </option>
            </select>
        </form>

        <div class="action-btns">
            <button class="btn btn-print" onclick="windows.print()"> Print</button>
            <a href="tambah.php" class="btn btn-add"> Tambah </a>
        </div>

        <div class="container">
            <div class="todo-grid">
                <div class="todo-card <?= $todo['status'] == 'done' ? 'dark' : 'light' ?>">
                    <h5 class="<?= $todo['status'] == 'done' ? 'line-trought' : '' ?>">
                        <?= $todo['title'] ?>
                    </h5>

                    <small class="todo-card <?= $todo['status'] == 'done' ? 'dark' : 'light' ?>">
                        <?= $todo['description'] ?>
                    </small>

                    <p class="todo-card <?= $todo['status'] == 'done' ? 'dark' : 'light' ?>">
                        <strong>Kategori : <?= $todo['category'] ?></strong>
                    </p>

                    <p class="todo-card <?= $todo['status'] == 'done' ? 'dark' : 'light' ?>">
                        <strong>Status : <?= $todo['status'] ?></strong>
                    </p>
                    <br>

                    <div class="todo-actions">
                        <div class="action-right">
                            <a href="edit.php?id_todo=<?= $todo['id_todo'] ?>" class="btn btn-edit">Edit</a>
                            <a href="hapus.php?id_todo=<?= $todo['id_todo'] ?>" class="btn btn-delete"
                            onclick="return confirm('Yakin ingin menghapus ini?');">Hapus</a>
                        </div>
                    </div>

                    <a href="favorite.php?id=<?= $todo['id_todo'] ?>" 
                        class="love <?= $todo['is_favorite'] ? 'active' : '' ?>">
                        <?= $todo['is_favorite'] ? '❤️' : '🤍'; ?>
                    </a>
                </div>
            </div>
        </div>

    </div>
</body>
</html>