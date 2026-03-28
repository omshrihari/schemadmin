# SchemaAdmin

**SchemaAdmin** is a lightweight, high-performance, and entirely **schema-driven PHP Admin Panel**. It allows you to generate a fully functional administrative interface for any MySQL database by simply defining your data structure in a JSON file.

No more writing repetitive CRUD code for every new table. Define your schema once, and SchemaAdmin handles the rest.

## 🚀 Features

-   **JSON-Driven UI**: Define your tables, fields, and validation rules in `config/schema.json`.
-   **Automated CRUD**: Full Create, Read, Update, and Delete functionality out of the box.
-   **Field Support**:
    -   Standard inputs (text, email, password, etc.)
    -   Select & Multiple Select dropdowns.
    -   Automatic **Slug Generation**.
    -   **File & Image Uploads** with automatic path management.
-   **Secure Authentication**: Built-in admin login system.
-   **Bulk Actions**: Easily activate, deactivate, or delete multiple records.
-   **Responsive Design**: Clean and modern interface for desktop and mobile.
-   **Environment Configuration**: Uses `.env` for secure database credential management.

## 🛠️ Tech Stack

-   **Backend**: PHP 8.x
-   **Database**: MySQL / MariaDB
-   **Configuration**: JSON-based schema
-   **Dependencies**: `vlucas/phpdotenv` for environment variables.

## 📋 Prerequisites

-   PHP 7.4 or higher
-   MySQL/MariaDB
-   Composer (for dependency management)

## ⚙️ Installation

1.  **Clone the repository**:
    ```bash
    git clone https://github.com/your-username/schema-admin.git
    cd schema-admin
    ```

2.  **Install dependencies**:
    ```bash
    composer install
    ```

3.  **Configure environment**:
    Copy `.env.example` to `.env` and update your database credentials:
    ```bash
    cp .env.example .env
    ```

4.  **Setup Database**:
    Import your SQL schema into your MySQL database.

5.  **Configure your Schema**:
    Edit `config/schema.json` to match your database tables and desired UI fields.

## 📖 Usage

### Defining a Table in `schema.json`

```json
{
  "products": {
    "page_name": "Product Management",
    "display": ["name", "price", "status"],
    "name": {
      "type": "text",
      "input": "text",
      "is_slug": true
    },
    "price": {
      "type": "number",
      "input": "text"
    },
    "image": {
      "type": "file",
      "upload_path": "uploads/products/"
    }
  }
}
```

## 🔐 Security

-   Uses `mysqli_real_escape_string` for SQL injection protection.
-   Environment variables for sensitive credentials.
-   Session-based authentication.

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).
