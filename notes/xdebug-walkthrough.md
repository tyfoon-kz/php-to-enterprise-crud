# Xdebug walkthrough

## Environment check

Command:

```bash
php -m | grep -i xdebug
```

Result: no `xdebug` module was listed in the current CLI environment, so the walkthrough used the allowed fallback.

## Intended breakpoint

The breakpoint belongs inside `src/products.php` in `findProductById()`, on the `foreach ($products as $product)` line. The goal is to stop before each comparison and inspect `$id` and `$product`.

## Fallback trace

Fallback command:

```bash
php scripts/find-product-trace.php
```

Observed values:

```text
iteration=1
id=2
product={"id":1,"name":"Keyboard","price":12000,"is_active":true}
matched=false
iteration=2
id=2
product={"id":2,"name":"Mouse","price":7000,"is_active":true}
matched=true
return={"id":2,"name":"Mouse","price":7000,"is_active":true}
```

On the first iteration `$id` was `2`, while `$product["id"]` was `1`, so the function continued. The product was found on the second iteration and the function returned the `Mouse` array.

## Difference from a breakpoint

The fallback prints selected values after adding diagnostic code. A breakpoint is more convenient because it lets me inspect all variables, step line by line, and change the watched expression without editing the program. The working `src/products.php` has no temporary `var_dump` or debug output.
