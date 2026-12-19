<?php

function withdraw(int $balance, int $withdraw)
{
    if ($balance < $withdraw) {
        throw new Exception("Balance is too low <br>");
    } else {
        return $balance - $withdraw ."<br>";
    }
}

try {
    echo withdraw(500, 12);
} catch (Exception $e) {
    echo "Result: " . $e->getMessage()."<br>";
} finally {
    echo "return Card<br>";
}
