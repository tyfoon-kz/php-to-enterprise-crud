# Design review

    Removed: `ProductFactoryInterface`, `AbstractProductService`, separate `RenameProductServiceInterface` and an inheritance tree for product types. They added names but no useful boundary for this small CRUD stage.

    Kept: `ProductRepository` because storage can change, and `Product` because domain state and behavior need a clear owner.

    Changelog: simplified service boundaries, removed inheritance where no `is-a` relationship existed, kept composition through repository dependency.
