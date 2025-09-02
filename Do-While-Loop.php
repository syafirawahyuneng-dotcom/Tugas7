<table border='1'>
    <th>No</th>
    <th>Nama</th>
    <th>Tinggi Badan</th>
    <th>Alamat</th>
    
<?php
$aku = 1;

do {
  echo "
    <tr>
        <th>".$aku."</th>
        <th>pink".$aku."</th>
        <th>45kg".$aku."</th>
        <th>jatiroto".$aku."</th>
    </tr>
";
$aku++;
} while ($aku<=11);
?>
</table>