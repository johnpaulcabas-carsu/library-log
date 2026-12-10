# Library Book Borrowing Log

A Laravel web application for managing a school library's book catalog and tracking book borrowing, due dates, overdue records, and returns.

## Author
- **John Paul Cabas** (Individual Project)

## Setup Instructions
1. Clone the repository:
   ```bash
   git clone [https://github.com/johnpaulcabas-carsu/library-log.git](https://github.com/johnpaulcabas-carsu/library-log.git)
   cd library-log
   ```
2. Install PHP dependencies:
   ```bash
   composer install
   ```
3. Create your environment file and generate an application key:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
4. Run database migrations and seed sample data:
   ```bash
   php artisan migrate --seed
   ```
5. Start the development server:
   ```bash
   php artisan serve
   ```
6. Open `http://127.0.0.1:8000` in your browser.

## Screenshots

### Books Catalog
![Books Catalog](screenshots/books-index.png)

### Add New Book
![Add New Book](screenshots/books-create.png)

### Book Details & Borrowing History
![Book Details](screenshots/books-show.png)

### Log New Book Borrowing
![Borrow a Book](screenshots/borrowings-create.png)

### Borrowing Log
![Borrowing Log](screenshots/borrowings-index.png)
