Requirements
- Functional Requirements
    - create, update, delete products
    - has authentication, authorization
    - has user account

- Non Functional Requirements

# products inventory
- Model
    - User - users management, create account, login
    - Product - products management [Field, Type, Rules]:
        - id, Auto-increment, Primary key
        - name, String (255), Required
        - description, Text, Nullable
        - price, Decimal (10,2), Required
        - stock, Integer, Default: 0
        - created_at, Timestamp, Auto-generated
        - updated_at, Timestamp, Auto-generated

- Controller (logic)
    - ProductsController
    - UsersController

- DB
    - 'products' table - to store products
        - title - product name
        - qty in stock
        - price