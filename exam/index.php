<?php
require "connect.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$player_name=$_POST['player_name'];
	$age=$_POST['age'];
	$city_id=$_POST['city_id'];

	$sql = "INSERT INTO exam_players (player_name,age,city_id) VALUES (?,?,?)";
	$stmt= $pdo->prepare($sql);
	$stmt->execute([$player_name,$age,$city_id]);
	header("Location:index.php");
	exit();
}

$sql="SELECT exam_players.city_id,exam_players.player_name,exam_players.age, exam_cities.city_name
FROM exam_players
INNER JOIN exam_cities ON exam_players.city_id=exam_cities.city_id";

$stmt=$pdo->query($sql);
$players= $stmt->fetchall(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<h1>Players</h1>
	<form method="POST">
		<label>player_name : </label>
		<input type="text" name="player_name">
		<label>age : </label>
		<input type="number" name="age">
		<label>city_id : </label>
		<input type="number" name="city_id">
		<button type="Submit">Insert</button>
	</form>
	<br>
	<table>
		<tr>
		<th>player_name</th><th>age</th><th>city_name</th>
		<tr>
		<?php foreach ($players as $player): ?>
			<tr>
			<td><?= htmlspecialchars($player['player_name']) ?></td>
			<td><?= htmlspecialchars($player['age']) ?></td>
			<td><?= htmlspecialchars($player['city_name']) ?></td>
			<tr>
		<?php endforeach ?>
	</table>

</body>
</html>