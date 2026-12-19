# PHP Error Handling, Constants and Strict Typing

Notes and practice code from Day 4 of my PHP and Laravel learning journey.

## Topics Covered

1. Exceptions
2. Class Constants
3. Strict Typing
4. Error Handling

## 1. Exceptions

- `throw` raises an error and stops the normal flow.
- `try` holds the risky code, `catch` handles the error.
- `finally` always runs, whether an error happened or not.
- A custom exception is just an empty class that extends `Exception`.
- Put specific `catch` blocks first and the generic one last.

```php
class DatabaseException extends Exception {}

try {
    throw new DatabaseException("Database not found");
} catch (DatabaseException $e) {
    echo $e->getMessage();
} catch (Exception $e) {
    echo "Something went wrong";
} finally {
    echo "Always runs";
}
```

## 2. Class Constants

- Declared with `const`, and the value never changes.
- Read with `ClassName::NAME` or `self::NAME`, without a dollar sign.

```php
class App {
    const NAME = "MyApp";

    public function show() {
        echo self::NAME;
    }
}

echo App::NAME;
```

## 3. Strict Typing

- `declare(strict_types=1);` goes at the top of the file.
- A wrong type now throws a `TypeError`, which can be caught.

```php
<?php
declare(strict_types=1);

function add(int $a, int $b) {
    return $a + $b;
}

try {
    echo add("5", 3);
} catch (TypeError $e) {
    echo $e->getMessage();
}
```

## 4. Error Handling

- `error_log` writes errors to a file instead of showing them to users.
- `set_exception_handler` is the last safety net for uncaught exceptions.
- `error_reporting` decides which kinds of errors PHP counts.
- `display_errors` decides whether errors show on screen (1 is on, 0 is off).

```php
<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

set_exception_handler(function ($e) {
    error_log($e->getMessage() . "\n", 3, "errors.log");
    echo "Something went wrong";
});

try {
    throw new Exception("Database not found");
} catch (Exception $e) {
    error_log($e->getMessage() . "\n", 3, "errors.log");
    throw $e;
} finally {
    echo "Always runs\n";
}
```

## Key Lesson

Show developers everything, show users nothing.

## Author

Aakash Vadher: [GitHub](https://github.com/vadheraakash26)
