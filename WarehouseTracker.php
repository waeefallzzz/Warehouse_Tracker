<?php
$day = $_GET['day'] ?? 'Day 1';

switch ($day) {
	case 'Day 2':
		$walis = 6; $keyboard = 8; $mouse = 7; $charger = 5; $earphones = 6;
		break;
	case 'Day 3':
		$walis = 7; $keyboard = 6; $mouse = 9; $charger = 7; $earphones = 5;
		break;
	case 'Day 4':
		$walis = 8; $keyboard = 7; $mouse = 8; $charger = 6; $earphones = 7;
		break;
	case 'Day 5':
		$walis = 6; $keyboard = 9; $mouse = 7; $charger = 8; $earphones = 6;
		break;
	case 'Day 6':
		$walis = 9; $keyboard = 8; $mouse = 10; $charger = 7; $earphones = 8;
		break;
	case 'Day 7':
		$walis = 10; $keyboard = 9; $mouse = 11; $charger = 8; $earphones = 9;
		break;
	default:
		$day = 'Day 1';
		$walis = 5; $keyboard = 7; $mouse = 8; $charger = 6; $earphones = 4;
}

$total = $walis + $keyboard + $mouse + $charger + $earphones;
$average = round($total / 5, 2);

switch ($day) {
	case 'Day 2':
		$name1 = 'Mouse';     $val1 = $mouse;
		$name2 = 'Charger';   $val2 = $charger;
		$name3 = 'Walis';     $val3 = $walis;
		$name4 = 'Earphones'; $val4 = $earphones;
		$name5 = 'Keyboard';  $val5 = $keyboard;
		break;
	case 'Day 3':
		$name1 = 'Earphones'; $val1 = $earphones;
		$name2 = 'Mouse';     $val2 = $mouse;
		$name3 = 'Keyboard';  $val3 = $keyboard;
		$name4 = 'Walis';     $val4 = $walis;
		$name5 = 'Charger';   $val5 = $charger;
		break;
	case 'Day 4':
		$name1 = 'Keyboard';  $val1 = $keyboard;
		$name2 = 'Earphones'; $val2 = $earphones;
		$name3 = 'Charger';   $val3 = $charger;
		$name4 = 'Mouse';     $val4 = $mouse;
		$name5 = 'Walis';     $val5 = $walis;
		break;
	case 'Day 5':
		$name1 = 'Charger';   $val1 = $charger;
		$name2 = 'Walis';     $val2 = $walis;
		$name3 = 'Mouse';     $val3 = $mouse;
		$name4 = 'Keyboard';  $val4 = $keyboard;
		$name5 = 'Earphones'; $val5 = $earphones;
		break;
	case 'Day 6':
		$name1 = 'Walis';     $val1 = $walis;
		$name2 = 'Keyboard';  $val2 = $keyboard;
		$name3 = 'Earphones'; $val3 = $earphones;
		$name4 = 'Charger';   $val4 = $charger;
		$name5 = 'Mouse';     $val5 = $mouse;
		break;
	case 'Day 7':
		$name1 = 'Mouse';     $val1 = $mouse;
		$name2 = 'Keyboard';  $val2 = $keyboard;
		$name3 = 'Walis';     $val3 = $walis;
		$name4 = 'Charger';   $val4 = $charger;
		$name5 = 'Earphones'; $val5 = $earphones;
		break;
	default:
		$name1 = 'Walis';     $val1 = $walis;
		$name2 = 'Keyboard';  $val2 = $keyboard;
		$name3 = 'Mouse';     $val3 = $mouse;
		$name4 = 'Charger';   $val4 = $charger;
		$name5 = 'Earphones'; $val5 = $earphones;
}
?>
<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<title>WPT Analyzer</title>
	<style>
		.high { color: green; font-weight: bold; }
	</style>
</head>
<body>
	<h1>Warehouse Performance Tracker</h1>

	<form>
		<label>Choose day:</label>
		<select name="day" onchange="this.form.submit()">
			<?php
			for ($i = 1; $i <= 7; $i++) {
				$label = "Day " . $i;
				if ($label === $day) {
					echo "<option selected>$label</option>";
				} else {
					echo "<option>$label</option>";
				}
			}
			?>
		</select>
	</form>

	<p>
		<b>High:</b> Walis, Keyboard, Mouse, Charger, Earphones<br>
		<b>Moderate:</b> Soap, Shampoo, Toothpaste, Toothbrush, Deodorant<br>
		<b>Low:</b> Camera, Bike, Aircon, Washing Machine, Taxi
	</p>

	<p>
		<b><?= $day ?></b> | Total: <?= $total ?> pcs |
		Average: <input value="<?= $average ?>" readonly>
	</p>

	<table>
		<tr>
			<th>Item</th>
			<th></th>
			<th>Average</th>
			<th>Performance</th>
		</tr>
		<?php
		if ($val1 > $average) { $label1 = 'High performer'; $class1 = 'high'; } else { $label1 = ''; $class1 = ''; }
		if ($val2 > $average) { $label2 = 'High performer'; $class2 = 'high'; } else { $label2 = ''; $class2 = ''; }
		if ($val3 > $average) { $label3 = 'High performer'; $class3 = 'high'; } else { $label3 = ''; $class3 = ''; }
		if ($val4 > $average) { $label4 = 'High performer'; $class4 = 'high'; } else { $label4 = ''; $class4 = ''; }
		if ($val5 > $average) { $label5 = 'High performer'; $class5 = 'high'; } else { $label5 = ''; $class5 = ''; }
		?>
		<tr><td><?= $name1 ?></td><td><?= $val1 ?> pcs</td><td><input value="<?= $average ?>" readonly></td><td class="<?= $class1 ?>"><?= $label1 ?></td></tr>
		<tr><td><?= $name2 ?></td><td><?= $val2 ?> pcs</td><td><input value="<?= $average ?>" readonly></td><td class="<?= $class2 ?>"><?= $label2 ?></td></tr>
		<tr><td><?= $name3 ?></td><td><?= $val3 ?> pcs</td><td><input value="<?= $average ?>" readonly></td><td class="<?= $class3 ?>"><?= $label3 ?></td></tr>
		<tr><td><?= $name4 ?></td><td><?= $val4 ?> pcs</td><td><input value="<?= $average ?>" readonly></td><td class="<?= $class4 ?>"><?= $label4 ?></td></tr>
		<tr><td><?= $name5 ?></td><td><?= $val5 ?> pcs</td><td><input value="<?= $average ?>" readonly></td><td class="<?= $class5 ?>"><?= $label5 ?></td></tr>
	</table>

</body>
</html>