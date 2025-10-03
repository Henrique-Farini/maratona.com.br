<?php
    $n = $_POST['n'];
    echo decbin($n);

?>
<form method="post">
    <p>Conversão de Binário</p>
    Digite um número: <br>
    <input type="text" name="n">
    <input type="submit" value="Converter em Binário">
</form>