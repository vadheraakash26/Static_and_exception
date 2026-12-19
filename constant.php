<?php
class constant
{
    const STATUS_PAID = "paid<br>";
    public static function hello()
    {
        echo self::STATUS_PAID;
    }
}
// constant::STATUS_PAID = "failed";
constant::hello();
echo constant::STATUS_PAID;
