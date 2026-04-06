<?php
require_once 'dbConfig.php';

$stmt = $pdo->prepare("SELECT * FROM concert_attendances");
$stmt->execute();
$results = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing Style Table</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #f9fafb;
            --text-main: #111827;
            --text-sub: #6b7280;
            --border-color: #e5e7eb;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            padding: 40px;
            color: var(--text-main);
        }

        .table-container {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: #fdfdfd;
            padding: 16px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-sub);
            border-bottom: 1px solid var(--border-color);
        }

        td {
            padding: 16px;
            border-bottom: 1px solid var(--border-color);
            font-size: 14px;
        }

        tr:last-child td { border-bottom: none; }

        tr:hover { background-color: #fcfcfc; }

        /* Status Badge Styling */
        .badge {
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-sold-out { background: #fee2e2; color: #991b1b; } /* Reddish */
        .status-scheduled { background: #dcfce7; color: #166534; } /* Greenish */
        .status-cancelled { background: #f3f4f6; color: #374151; } /* Gray */

        .amount { font-weight: 600; }
        .sub-text { color: var(--text-sub); font-size: 12px; }
    </style>
</head>
<body>

    <div style="margin-bottom: 20px;">
        <h2 style="margin: 0;">Concert Management</h2>
        <p class="sub-text">View and manage your latest concert attendance records</p>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Concert & Date</th>
                    <th>Status</th>
                    <th>Attendees</th>
                    <th>Ticket Price</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                <tr>
                    <td>
                        <div style="font-weight: 500;"><?php echo $row['concert_name']; ?></div>
                        <div class="sub-text"><?php echo date('M d, Y', strtotime($row['concert_date'])); ?></div>
                    </td>
                    <td>
                        <?php 
                            $statusClass = 'status-' . strtolower(str_replace(' ', '-', $row['status']));
                        ?>
                        <span class="badge <?php echo $statusClass; ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>
                    <td>
                        <?php echo number_format($row['attendees_count']); ?>
                        <div class="sub-text">Pax</div>
                    </td>
                    <td class="amount">
                        $<?php echo number_format($row['ticket_price'], 2); ?>
                        <span class="sub-text">USD</span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>
</html>