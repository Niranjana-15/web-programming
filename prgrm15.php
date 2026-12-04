<?php
$players = array(
    "Rishabh pant" => 27000000,
    "Shreyas Iyer" => 26750000,
    "Cameron Green" => 25200000,
    "Sanju Samson" => 1800000,
    "heinrich klaasen" => 2300000
);
// Sort by salary in descending order
arsort($players);
?>
<html>
<body style="background:#F5F0E6;font-family:Arial;">
<h2 align="center">Indian Cricket Players Salary</h2>
<table border="1" cellpadding="10" align="center"
style="background:grey;">
<tr>
<th>Sl no</th>
<th>Player Name</th>
<th>Salary (Rs.)</th>
</tr>
<?php
$i = 1;
foreach($players as $name => $salary)
{
?>
<tr>
<td><?php echo $i; ?></td>
<td><?php echo $name; ?></td>
<td><?php echo number_format($salary); ?></td>
</tr>
<?php
    $i++;
}
?>
</table>
</body>
</html>
