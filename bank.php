// Bank Account Program in PHP

<?php

class BankAccount
{
    private string $owner;
    private float $balance;
    private array $history = [];

    public function __construct(string $owner, float $balance = 0.0)
    {
        $this->owner = $owner;
        $this->balance = $balance;
    }

    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            echo "Amount must be greater than zero.\n";
            return;
        }
        $this->balance += $amount;
        $this->history[] = sprintf("Deposit   +%.2f", $amount);
        echo "Deposited " . number_format($amount, 2) . "\n";
    }

    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            echo "Amount must be greater than zero.\n";
        } elseif ($amount > $this->balance) {
            echo "Insufficient funds.\n";
        } else {
            $this->balance -= $amount;
            $this->history[] = sprintf("Withdraw  -%.2f", $amount);
            echo "Withdrew " . number_format($amount, 2) . "\n";
        }
    }

    public function showBalance(): void
    {
        echo "{$this->owner}'s balance: " . number_format($this->balance, 2) . "\n";
    }

    public function showHistory(): void
    {
        if (empty($this->history)) {
            echo "No transactions yet.\n";
            return;
        }
        foreach ($this->history as $i => $entry) {
            echo ($i + 1) . ". $entry\n";
        }
    }
}

function ask(string $prompt): string
{
    echo $prompt;
    return trim(fgets(STDIN));
}

$name = ask("Enter account owner name: ");
$account = new BankAccount($name);

while (true) {
    echo "\n=== Bank Account ===\n";
    echo "1. Deposit\n";
    echo "2. Withdraw\n";
    echo "3. Show balance\n";
    echo "4. Transaction history\n";
    echo "5. Quit\n";

    switch (ask("Choose: ")) {
        case "1":
            $account->deposit((float) ask("Amount: "));
            break;
        case "2":
            $account->withdraw((float) ask("Amount: "));
            break;
        case "3":
            $account->showBalance();
            break;
        case "4":
            $account->showHistory();
            break;
        case "5":
            echo "Goodbye!\n";
            exit;
        default:
            echo "Invalid choice.\n";
    }
}
