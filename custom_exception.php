<?PHP

class InsufficientBalanceException extends Exception {}
function withdraw(int $balance, int $withdraw)
{
    if ($balance < $withdraw) {
        throw new InsufficientBalanceException("Balance is too low <br>");
    } else {
        return $balance - $withdraw . "<br>";
    }
}

try {
    echo withdraw(500, 900);
} catch (InsufficientBalanceException $e) {
    echo $e->getMessage();
} finally {
    echo "Return card";
}
