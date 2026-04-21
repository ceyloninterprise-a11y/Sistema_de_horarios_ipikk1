<?php
include("../config.php");
require_once __DIR__ . '/auth_check.php';

$sql = "SELECT id, nome FROM disciplinas";
$result = $mysqli->query($sql);

while ($d = $result->fetch_assoc()) {
    echo "<option value='{$d['id']}'>{$d['nome']}</option>";
}
