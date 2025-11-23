<table border='1'>
    <th>No</th>
    <th>Nama</th>

<?php
$i = 1;

do{
    echo "
    <tr>
        <th>".$i."</th>
        <th>Riki".$i."</th>
    </tr>
";
$i++;
} while ($i<=11);
?>
</table>