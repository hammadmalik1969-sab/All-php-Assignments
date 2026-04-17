<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily Sales Report</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #1f4037, #99f2c8);
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        table {
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card p-4">

        <h2 class="text-center mb-4">🍽️ Savor Foods - Daily Sales Report</h2>

        <table class="table table-dark table-striped table-hover table-bordered text-center">
            <thead class="table-success text-dark">
                <tr>
                    <th>Food Item</th>
                    <th>Quantity Sold</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $dailySales = [
                    "Chicken Pulao" => 450,
                    "Zinger Burger" => 200,
                    "Fries" => 150
                ];

                $total = 0;

                foreach ($dailySales as $food => $quantity) {
                    $total += $quantity;

                    echo "<tr>";
                    echo "<td>$food</td>";
                    echo "<td>$quantity</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>

            <tfoot>
                <tr class="table-warning text-dark fw-bold">
                    <td>Total</td>
                    <td>
                        <?php echo $total; ?>
                    </td>
                </tr>
            </tfoot>

        </table>

    </div>
</div>

</body>
</html>