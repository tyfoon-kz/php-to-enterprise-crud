# Inheritance vs composition

Inheritance is compact when the type itself really is a stable product subtype: a physical product and a digital product can each implement delivery behavior. It starts to hurt when delivery rules change independently from product identity.

Composition is more flexible for delivery because the product receives a `DeliveryPolicy`. Adding pickup, electronic delivery or city-only delivery means adding or replacing a policy without creating a deeper product hierarchy.

The practical conclusion is not that inheritance is always bad. It is useful for a true `is-a` relationship, but composition is the better fit when the changing part is a separate responsibility.

## Checks

```bash
php examples/oop/inheritance_delivery.php
php examples/oop/composition_delivery.php
```
