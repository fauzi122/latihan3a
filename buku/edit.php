<?php
$id = (int) ($_GET['id'] ?? 0);
header('Location: ../index.php?page=buku&edit=' . $id);
exit;
