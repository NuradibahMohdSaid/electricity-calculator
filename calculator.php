<?php
// function to calculate the power, energy and total charge
function calculateElectricity($voltage, $current, $rate)
{
    // Power (W) = Voltage (V) * Current (A)
    $power = $voltage * $current;

    // change to kW
    $powerKw = $power / 1000;

    // change rate from sen to RM
    $rateRm = $rate / 100;

    // calculate energy and total for every hour (1 to 24)
    $data = array();
    for ($hour = 1; $hour <= 24; $hour++) {
        $energy = $powerKw * $hour;
        $total = $energy * $rateRm;

        $data[] = array(
            'hour' => $hour,
            'energy' => $energy,
            'total' => round($total, 2)
        );
    }

    return array(
        'power' => $powerKw,
        'rate' => $rateRm,
        'data' => $data
    );
}

$voltage = "";
$current = "";
$rate = "";
$result = null;
$error = "";

// when user click the calculate button
if (isset($_POST['calculate'])) {
    $voltage = $_POST['voltage'];
    $current = $_POST['current'];
    $rate = $_POST['rate'];

    // make sure all input are numbers
    if (!is_numeric($voltage) || !is_numeric($current) || !is_numeric($rate)) {
        $error = "Please enter numbers only.";
    } else {
        $result = calculateElectricity($voltage, $current, $rate);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Electricity Consumption Calculator</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f3f2fb;
        }
        .card-header {
            background: linear-gradient(to right, #4e73df, #7b4fd6);
            color: white;
        }
        .btn-purple {
            background: linear-gradient(to right, #4e73df, #7b4fd6);
            color: white;
        }
        .btn-purple:hover {
            color: white;
            opacity: 0.9;
        }
        .table thead th {
            background-color: #5a4fcf;
            color: white;
        }
    </style>
</head>
<body>

<div class="container my-5" style="max-width: 650px;">
    <div class="card shadow-sm">
        <div class="card-header text-center">
            <h3 class="mb-0">Electricity Consumption Calculator</h3>
        </div>

        <div class="card-body">
            <?php if ($error != "") { ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php } ?>

            <form method="post" action="">
                <div class="form-group">
                    <label for="voltage">Voltage (V)</label>
                    <input type="number" step="any" class="form-control" id="voltage" name="voltage" value="<?php echo htmlspecialchars($voltage); ?>" required>
                </div>

                <div class="form-group">
                    <label for="current">Current (A)</label>
                    <input type="number" step="any" class="form-control" id="current" name="current" value="<?php echo htmlspecialchars($current); ?>" required>
                </div>

                <div class="form-group">
                    <label for="rate">Current Rate (sen/kWh)</label>
                    <input type="number" step="any" class="form-control" id="rate" name="rate" value="<?php echo htmlspecialchars($rate); ?>" required>
                </div>

                <button type="submit" name="calculate" class="btn btn-purple btn-block">Calculate</button>
            </form>

            <?php if ($result != null) { ?>
                <hr class="my-4">

                <h4>Calculation Result</h4>
                <p><b>Power:</b> <?php echo $result['power']; ?> kW</p>
                <p><b>Rate:</b> RM <?php echo $result['rate']; ?></p>

                <table class="table table-bordered table-striped text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Hour</th>
                            <th>Energy (kWh)</th>
                            <th>Total (RM)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($result['data'] as $row) {
                        ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><?php echo $row['hour']; ?></td>
                                <td><?php echo $row['energy']; ?></td>
                                <td><?php echo $row['total']; ?></td>
                            </tr>
                        <?php
                            $no++;
                        }
                        ?>
                    </tbody>
                </table>
            <?php } ?>
        </div>
    </div>
</div>

</body>
</html>
