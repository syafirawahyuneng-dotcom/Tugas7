<table border='1'>
    <th>No</th>
    <th>Nama</th>
    <th>Kelas</th>
    
<?php
for ($x = 1; $x <= 10; $x++) {
  echo "
    <tr>
        <th>".$x."</th>
        <th>Sapira".$x."</th>
        <th>Xrpl3".$x."</th>
    </tr>
";
}
?>
</table>