# Homework 06 — Online Bookstore ERD

**Student:** Le Thu Phuong (23070512)  
**Database:** `bookstore_db`  
**Notation:** PK = primary key; FK = foreign key; UQ = unique; nullable FK = optional relationship.

## 1. Relationship diagram

The Mermaid diagram is text-based and renders on GitHub. The relationship table below also works in plain Markdown.

```mermaid
erDiagram
    PUBLISHERS ||--o{ BOOKS : publishes
    CATEGORIES o|--o{ CATEGORIES : parent_of
    BOOKS ||--o{ BOOK_AUTHORS : has
    AUTHORS ||--o{ BOOK_AUTHORS : writes
    BOOKS ||--o{ BOOK_CATEGORIES : classified_in
    CATEGORIES ||--o{ BOOK_CATEGORIES : contains
    CUSTOMERS ||--o{ ORDERS : places
    ORDERS ||--o{ ORDER_ITEMS : contains
    BOOKS ||--o{ ORDER_ITEMS : ordered_as
    CUSTOMERS ||--o{ REVIEWS : writes
    BOOKS ||--o{ REVIEWS : receives
    AUTHORS {
        int id PK
        varchar name 
        text biography 
        varchar nationality 
        date birth_date 
        datetime created_at 
    }
    PUBLISHERS {
        int id PK
        varchar name UK
        varchar address 
        varchar website 
        datetime created_at 
    }
    CATEGORIES {
        int id PK
        varchar name UK
        text description 
        int parent_id FK
    }
    BOOKS {
        int id PK
        varchar title 
        varchar isbn UK
        int publisher_id FK
        text description 
        decimal price 
        int stock 
        date publication_date 
        datetime created_at 
    }
    BOOK_AUTHORS {
        int book_id PK, FK
        int author_id PK, FK
    }
    BOOK_CATEGORIES {
        int book_id PK, FK
        int category_id PK, FK
    }
    CUSTOMERS {
        int id PK
        varchar name 
        varchar email UK
        varchar password_hash 
        varchar phone 
        varchar address 
        datetime created_at 
    }
    ORDERS {
        int id PK
        int customer_id FK
        datetime order_date 
        enum status 
        decimal total_amount 
        varchar shipping_address 
    }
    ORDER_ITEMS {
        int id PK
        int order_id FK
        int book_id FK
        int quantity 
        decimal unit_price 
        decimal subtotal 
    }
    REVIEWS {
        int id PK
        int customer_id FK
        int book_id FK
        tinyint rating 
        text comment 
        datetime review_date 
    }
```

## 2. Cardinality and foreign key mapping

| Parent | Child | Cardinality | Foreign key | ON DELETE | ON UPDATE |
|---|---|---|---|---|---|
| publishers | books | 1:N | books.publisher_id | RESTRICT | CASCADE |
| categories | categories | 0..1:N | categories.parent_id | SET NULL | CASCADE |
| books | book_authors | 1:N | book_authors.book_id | CASCADE | CASCADE |
| authors | book_authors | 1:N | book_authors.author_id | CASCADE | CASCADE |
| books | book_categories | 1:N | book_categories.book_id | CASCADE | CASCADE |
| categories | book_categories | 1:N | book_categories.category_id | CASCADE | CASCADE |
| customers | orders | 1:N | orders.customer_id | RESTRICT | CASCADE |
| orders | order_items | 1:N | order_items.order_id | CASCADE | CASCADE |
| books | order_items | 1:N | order_items.book_id | RESTRICT | CASCADE |
| customers | reviews | 1:N | reviews.customer_id | CASCADE | CASCADE |
| books | reviews | 1:N | reviews.book_id | CASCADE | CASCADE |

Conceptual M:N relationships:

- Books ↔ authors through `book_authors`.
- Books ↔ categories through `book_categories`.
- Orders ↔ books through `order_items`.

A parent may have zero or many child rows; each child must reference one parent except for the optional parent category. An order should contain at least one line as a business rule; that minimum is not enforced by a foreign key alone. The seed data satisfies it. Category cycles are not prevented by the self-reference alone.

## 3. Entity attributes

All ID and FK columns use `INT UNSIGNED`; surrogate primary keys auto-increment. The exact schema is in [bookstore_db.sql](bookstore_db.sql).

### `authors`

| Attribute | Data type | Key / note |
|---|---|---|
| `id` | INT UNSIGNED | PK |
| `name` | VARCHAR(120) | — |
| `biography` | TEXT | — |
| `nationality` | VARCHAR(80) | — |
| `birth_date` | DATE | — |
| `created_at` | DATETIME | — |

### `publishers`

| Attribute | Data type | Key / note |
|---|---|---|
| `id` | INT UNSIGNED | PK |
| `name` | VARCHAR(150) | UQ |
| `address` | VARCHAR(255) | — |
| `website` | VARCHAR(255) | — |
| `created_at` | DATETIME | — |

### `categories`

| Attribute | Data type | Key / note |
|---|---|---|
| `id` | INT UNSIGNED | PK |
| `name` | VARCHAR(100) | UQ |
| `description` | TEXT | — |
| `parent_id` | INT UNSIGNED | FK |

### `books`

| Attribute | Data type | Key / note |
|---|---|---|
| `id` | INT UNSIGNED | PK |
| `title` | VARCHAR(200) | — |
| `isbn` | VARCHAR(13) | UQ |
| `publisher_id` | INT UNSIGNED | FK |
| `description` | TEXT | — |
| `price` | DECIMAL(12,2) | — |
| `stock` | INT | — |
| `publication_date` | DATE | — |
| `created_at` | DATETIME | — |

### `book_authors`

| Attribute | Data type | Key / note |
|---|---|---|
| `book_id` | INT UNSIGNED | PK, FK |
| `author_id` | INT UNSIGNED | PK, FK |

### `book_categories`

| Attribute | Data type | Key / note |
|---|---|---|
| `book_id` | INT UNSIGNED | PK, FK |
| `category_id` | INT UNSIGNED | PK, FK |

### `customers`

| Attribute | Data type | Key / note |
|---|---|---|
| `id` | INT UNSIGNED | PK |
| `name` | VARCHAR(120) | — |
| `email` | VARCHAR(150) | UQ |
| `password_hash` | VARCHAR(255) | — |
| `phone` | VARCHAR(20) | — |
| `address` | VARCHAR(255) | — |
| `created_at` | DATETIME | — |

### `orders`

| Attribute | Data type | Key / note |
|---|---|---|
| `id` | INT UNSIGNED | PK |
| `customer_id` | INT UNSIGNED | FK |
| `order_date` | DATETIME | — |
| `status` | ENUM | — |
| `total_amount` | DECIMAL(14,2) | Stored transaction total |
| `shipping_address` | VARCHAR(255) | — |

### `order_items`

| Attribute | Data type | Key / note |
|---|---|---|
| `id` | INT UNSIGNED | PK |
| `order_id` | INT UNSIGNED | FK |
| `book_id` | INT UNSIGNED | FK |
| `quantity` | INT | — |
| `unit_price` | DECIMAL(12,2) | — |
| `subtotal` | DECIMAL(14,2) | Generated: quantity × unit_price |

Composite unique key: `(order_id, book_id)`.

### `reviews`

| Attribute | Data type | Key / note |
|---|---|---|
| `id` | INT UNSIGNED | PK |
| `customer_id` | INT UNSIGNED | FK |
| `book_id` | INT UNSIGNED | FK |
| `rating` | TINYINT | — |
| `comment` | TEXT | — |
| `review_date` | DATETIME | — |

Composite unique key: `(customer_id, book_id)`.

## 4. Normalization

- **1NF:** One value per field; separate junction tables instead of repeating author or category columns.
- **2NF:** Junction-table composite keys identify whole relationships. No author name or book title is stored in a junction table.
- **3NF:** Publisher details live only in publishers, customer details in customers, and category details in categories. Books and orders reference the relevant keys. The shipping address and unit price are historical transaction facts.
- **Required derived values:** `subtotal` is generated by the database; `total_amount` is a stored order-level snapshot required by the assignment and must be recalculated if lines change. This is a documented, intentional exception to a fully non-redundant design; the normalized core does not duplicate master data.
