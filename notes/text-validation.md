# Text and validation notes

`DateTimeImmutable` is convenient for learning because operations such as `modify('+7 days')` return a new object. The original creation date is not changed by accident.

The timezone should be explicit. Without `DateTimeZone('Asia/Almaty')`, the result depends on the machine configuration and may differ between local, CI and production.

`strlen` counts bytes. `mb_strlen($name, 'UTF-8')` counts Unicode characters, so names like `Чайник` and `Қалам` are measured correctly for validation.

Validation decides whether input is acceptable. Escaping prepares already accepted text for a target context, for example HTML output through `htmlspecialchars`.

`filter_var(..., FILTER_VALIDATE_INT)` can return integer `0`, so the failure check must be `=== false`. A loose check would treat a valid zero as failure in cases where zero is allowed.
