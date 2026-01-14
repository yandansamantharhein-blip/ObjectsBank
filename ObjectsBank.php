<?php

class Account {
    public $accountNumber;
    public $accountType;
    public $balance;

    public function __construct($accountNumber, $accountType, $balance) {
        $this->accountNumber = $accountNumber;
        $this->accountType = $accountType;
        $this->balance = $balance;
    }
}

class Customer {
    public $firstName;
    public $lastName;
    public $accounts; 

    public function __construct($firstName, $lastName, $accounts) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->accounts = $accounts;
    }

    public function getFullName() {
        return $this->firstName . " " . $this->lastName;
    }
}

// create 4 accounts
$accounts = [
    new Account("1001-001", "Savings", 15000),
    new Account("1001-002", "Checking", -2500.50),
    new Account("1001-003", "Payroll", 8200.75),
    new Account("1001-004", "Time Deposit", -500)
];


$customer = new Customer("Samantha", "Yandan", $accounts);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bank Accounts</title>
    <style>
        body {
            font-family: Arial;
            background-color: #1f2933;
            color: white;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 40px auto;
        }
        .header {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .header img {
            width: 80px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #444;
            text-align: left;
        }
        th {
            background-color: #111827;
        }
        .credit {
            color: #22c55e;
        }
        .overdrawn {
            color: orange;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <img src="images/sarhei financial.jpg" alt="Bank Logo">
        <h1><?php echo $customer->getFullName(); ?>'s Accounts</h1>
    </div>

    <table>
        <tr>
            <th>Account Number</th>
            <th>Type</th>
            <th>Balance</th>
        </tr>

        <?php foreach ($customer->accounts as $account): ?>
            <tr>
                <td><?php echo $account->accountNumber; ?></td>
                <td><?php echo $account->accountType; ?></td>
                <td class="<?php echo ($account->balance >= 0) ? 'credit' : 'overdrawn'; ?>">
                    ₱<?php echo number_format($account->balance, 2); ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
