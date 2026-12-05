<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Actualización Masiva</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.drop-zone {
    border: 2px dashed #0d6efd;
    padding: 40px;
    text-align: center;
    cursor: pointer;
    border-radius: 10px;
}
.drop-zone.dragover {
    background-color: #e7f1ff;
}
</style>

</head>
<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">
<div class="card-body">

<h3 class="mb-4">📂 Actualización masiva de activos</h3>

<form id="formUpload" action="preview.php" method="POST" enctype="multipart/form-data">

<div class="drop-zone" id="dropZone">
    <p>Arrastra tu archivo Excel aquí o haz clic</p>
    <input type="file" name="archivo" id="fileInput" hidden required>
</div>

<div class="mt-3">
    <button class="btn btn-primary">Vista previa</button>
</div>

</form>

</div>
</div>

</div>

<script>
const dropZone = document.getElementById("dropZone");
const fileInput = document.getElementById("fileInput");

dropZone.addEventListener("click", () => fileInput.click());

dropZone.addEventListener("dragover", (e) => {
    e.preventDefault();
    dropZone.classList.add("dragover");
});

dropZone.addEventListener("dragleave", () => {
    dropZone.classList.remove("dragover");
});

dropZone.addEventListener("drop", (e) => {
    e.preventDefault();
    dropZone.classList.remove("dragover");
    fileInput.files = e.dataTransfer.files;
});
</script>

</body>
</html>