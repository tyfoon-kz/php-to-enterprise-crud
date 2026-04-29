# Interface vs abstract vs final

    `ProductRepository` should be an interface because services need a storage contract and should not care whether products are kept in memory, JSON or a database.

    `ProductImport` can be an abstract class because CSV and JSON imports share a fixed import algorithm: read rows, normalize fields, then return normalized product data. Subclasses only provide the source-specific row reader.

    `Money`, `ProductSku` and DTO objects should usually be `final` because extending value objects creates surprising equality and validation rules. Composition is clearer than inheritance for adding behavior around them.
