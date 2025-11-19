<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title_az = $_POST["title_az"];
    $text_az = $_POST["text_az"];
    $title_en = $_POST["title_en"];
    $text_en = $_POST["text_en"];

    if (!empty($_FILES["image"]["name"])) {
        $file = "uploads/" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $file);
    }

    echo "<b>Yadda saxlanıldı</b>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
</head>

<body class="p-4">

<form method="post" enctype="multipart/form-data">

    <ul class="nav nav-tabs">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#az">AZ</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#en">EN</a></li>
    </ul>

    <div class="tab-content border p-3">

        <div class="tab-pane fade show active" id="az">
            <input class="form-control mb-3" name="title_az" placeholder="Başlıq">
            <input class="form-control mb-3" type="file" name="image">
            <textarea class="form-control" name="text_az"></textarea>
            <script> CKEDITOR.replace('text_az'); </script>
        </div>

        <div class="tab-pane fade" id="en">
            <input class="form-control mb-3" name="title_en" placeholder="Title">
            <textarea class="form-control" name="text_en"></textarea>
            <script> CKEDITOR.replace('text_en'); </script>
        </div>

    </div>

    <button class="btn btn-success mt-3">Yadda saxla</button>
</form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
