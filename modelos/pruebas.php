<?php

public function totalcomisionpsaldohoy()
    {
        $sql="SELECT SUM(saldo) as total_comisionpsaldo FROM comisionpsaldo INNER JOIN SUM(saldo) as total_comisionpsaldo FROM samirsaldo";
        return ejecutarConsulta($sql);
    }

    SELECT (SUM(SELECT saldo as total_disponiblesaldo FROM disponiblesaldo WHERE id_disponibleSaldo = (SELECT MAX(id_disponibleSaldo) FROM disponiblesaldo) AND SELECT saldo as total_samirsaldo FROM samirsaldo WHERE id_samirSaldo = (SELECT MAX(id_samirSaldo) FROM samirsaldo)))


    <?php if ($_SESSION['escritorio'] === "admin8") { 
    	?>
        <li class="lista">
            <a href= totalsamirsaldohoy
        </li>
        <li>
            <a href="pagina2.php">Administrar</a>
        </li>

       
       