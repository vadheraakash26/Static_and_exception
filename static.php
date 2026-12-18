<?PHP
class counter
{
    public static $a = 0;
    public static $b = 0;
    public $normal = 0;

    public static function increment($name)
    {
        if ($name == "a") {
            self::$a++;
        } else {
            self::$b++;
        }
    }
    public function simple()
    {
        self::$a++;
        $this->normal++;
    }
}
$x = new counter();
$y = new counter();
$x->simple();
$y->simple();

echo "static a:" . counter::$a . "<br>";
echo "x normal:" . $x->normal . "<br>";
echo "y normal:" . $y->normal . "<br>";

counter::increment("a");
counter::increment("b");
counter::increment("b");

echo "a " . counter::$a . "<br>";
echo "b " . counter::$b . "<br>";
