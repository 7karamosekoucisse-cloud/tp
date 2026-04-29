<?php
require_once 'test.php';

if (isset($_POST['ajouter'])) {
    $sql = "INSERT INTO etudiant(nom,prenom,age,email) VALUES(?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['age'],
        $_POST['email']
    ]);
    header("Location:index.php");
    exit();
}

if (isset($_GET['supprimer'])) {
    $stmt = $pdo->prepare("DELETE FROM etudiant WHERE id=?");
    $stmt->execute([$_GET['supprimer']]);
    header("Location:index.php");
    exit();
}

if (isset($_POST['modifier'])) {
    $sql = "UPDATE etudiant SET nom=?,prenom=?,age=?,email=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['age'],
        $_POST['email'],
        $_POST['id']
    ]);
    header("Location:index.php");
    exit();
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM etudiant WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

$result = $pdo->query("SELECT * FROM etudiant ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Gestion Étudiants</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    min-height:100vh;
    padding:40px;
}

.container{
    width:95%;
    max-width:1200px;
    margin:auto;
}

.title{
    color:white;
    text-align:center;
    font-size:38px;
    margin-bottom:30px;
    font-weight:bold;
}

.card{
    background:white;
    border-radius:18px;
    padding:25px;
    box-shadow:0 15px 35px rgba(0,0,0,0.25);
    margin-bottom:30px;
}

h2{
    margin-bottom:20px;
    color:#2c5364;
}

form{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:15px;
}

input{
    padding:12px;
    border:1px solid #ccc;
    border-radius:10px;
    outline:none;
}

input:focus{
    border-color:#2c5364;
}

button{
    border:none;
    padding:12px;
    border-radius:10px;
    cursor:pointer;
    font-weight:bold;
    color:white;
    transition:0.3s;
}

.btn-add{
    background:#28a745;
}

.btn-edit{
    background:#007bff;
}

.btn-delete{
    background:#dc3545;
}

button:hover{
    transform:scale(1.05);
}

table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:12px;
}

table th{
    background:#2c5364;
    color:white;
    padding:14px;
}

table td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #eee;
}

table tr:hover{
    background:#f5f5f5;
}

.actions a{
    text-decoration:none;
    color:white;
    padding:8px 12px;
    border-radius:8px;
    margin:0 3px;
    font-size:14px;
}

.edit{
    background:#007bff;
}

.delete{
    background:#dc3545;
}

@media(max-width:768px){
    table{
        font-size:13px;
    }
}
</style>
</head>

<body>

<div class="container">

<div class="title">🎓 Gestion des Étudiants</div>

<div class="card">
<?php if($edit){ ?>
<h2>✏ Modifier Étudiant</h2>

<form method="post">
<input type="hidden" name="id" value="<?= $edit['id'] ?>">
<input type="text" name="nom" value="<?= $edit['nom'] ?>" placeholder="Nom" required>
<input type="text" name="prenom" value="<?= $edit['prenom'] ?>" placeholder="Prénom" required>
<input type="number" name="age" value="<?= $edit['age'] ?>" placeholder="Age" required>
<input type="email" name="email" value="<?= $edit['email'] ?>" placeholder="Email" required>
<button class="btn-edit" type="submit" name="modifier">Modifier</button>
</form>

<?php } else { ?>

<h2>➕ Ajouter Étudiant</h2>

<form method="post">
<input type="text" name="nom" placeholder="Nom" required>
<input type="text" name="prenom" placeholder="Prénom" required>
<input type="number" name="age" placeholder="Age" required>
<input type="email" name="email" placeholder="Email" required>
<button class="btn-add" type="submit" name="ajouter">Ajouter</button>
</form>

<?php } ?>
</div>

<div class="card">
<h2>📋 Liste des Étudiants</h2>

<table>
<tr>
<th>ID</th>
<th>Nom</th>
<th>Prénom</th>
<th>Age</th>
<th>Email</th>
<th>Actions</th>
</tr>

<?php while($row = $result->fetch(PDO::FETCH_ASSOC)){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['nom'] ?></td>
<td><?= $row['prenom'] ?></td>
<td><?= $row['age'] ?></td>
<td><?= $row['email'] ?></td>
<td class="actions">
<a class="edit" href="index.php?edit=<?= $row['id'] ?>">Modifier</a>
<a class="delete" onclick="return confirm('Supprimer cet étudiant ?')" href="index.php?supprimer=<?= $row['id'] ?>">Supprimer</a>
</td>
</tr>
<?php } ?>

</table>
</div>

</div>

</body>
</html>