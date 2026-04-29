# Debugging Report

## Expected

`writeOff(productId, amount, reason)` must either update `products.quantity` and add one `stock_movements` row in the same transaction, or change nothing.

## Actual Bug

The training bug was a write-off implementation that subtracted stock first and inserted the movement later without checking `quantity >= amount`. If the movement insert failed, product quantity could be changed without an audit row.

## Reproduction

1. Create a product with quantity `1`.
2. Call `writeOff($id, 2, 'manual test')`.
3. Observe that stock must stay at `1` and no movement row must be created.

## Cause

The repository did not treat the stock update and movement insert as one unit of work. It also did not check whether the guarded `UPDATE` affected exactly one row.

## Fix

`PdoProductRepository::writeOff()` now starts a transaction inside `try`, updates stock with `AND quantity >= :amount`, inserts the negative movement, commits on success and rolls back when any exception is raised.

## Regression Test

`tests/Integration/PdoProductRepositoryTest.php::testWriteOffRollsBackWhenStockIsNotEnough` covers the insufficient-stock path.
