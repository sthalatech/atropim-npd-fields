Create four classifications with `Type = NPD Spec` and assign each to Product:

- `NPD Food Spec`: Ingredients, Net Quantity, Shelf Life, Storage, FSSAI Claims, Label Claims.
- `NPD Medicine Spec`: Formulation, Dosage Form, Pack Size, Shelf Life, Licence, Label Claims.
- `NPD Clothing Spec`: Fabric, Size Range, Colours, Care Instructions.
- `NPD Temple Product Spec`: Material, Dimensions, Weight, Finish, Packaging.

Add each attribute from **Administration → Attributes**, then attach it to the matching classification from the classification's Attributes panel. AtroCore's native single-classification support controls which spec set appears on a product.

Saved searches are ordinary AtroCore user/admin records and are intentionally not seeded by this module:

- Products by NPD stage, owner and category
- Products with open tasks (`NPD Open Tasks` is not empty)
- Products past planned launch date
- Products due for post-launch review
