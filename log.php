<?php
$dataHora = date('d/m/Y H:i:s');
$ip = $_SERVER['REMOTE_ADDR'];
$log = "A Victoria visualizou em: " . $dataHora . " [IP: " . $ip . "]\n";
file_put_contents("acessos.txt", $log, FILE_APPEND);
?>