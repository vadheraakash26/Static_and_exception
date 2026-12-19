<?PHP

declare(strict_types=1);
function add(int $a, int $b)
{
    return $a + $b;
}
try {
    echo add(234, 45);
} catch (TypeError $e) {
    echo $e->getMessage();
}
