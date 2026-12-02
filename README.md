# Library Book Borrowing Log

A Laravel web application that helps a school librarian manage books and record
borrowing and returning transactions. It tracks how many copies of each book are
available, who borrowed a book, when it is due, and whether it has been returned or is overdue.

## Group Members
- Lex Jush F. Bonotan
- Althea Tajora
- Dhea Ferrer Toriser

## Features
- Books: view, add, edit, delete, and see a book's borrowing history
- Borrow a book (copies decrease by 1)
- Return a book (copies increase by 1)
- Borrowing log with status labels: Borrowed, Overdue (highlighted in red), Returned
- Filter the log by status: All / Borrowed / Overdue / Returned
- Validation messages and success/error flash messages

## Business Rules
1. A book cannot be borrowed if no copies are available.
2. The due date must be after today.
3. ISBN must be unique.
4. A book cannot be deleted if it still has unreturned borrowings.
5. A borrowing that has already been returned cannot be returned again.

## Tech Stack
- Laravel Framework 13.43.0
- PHP 8.5.9
- PostgreSQL
- Bootstrap 5 (CDN)

## Requirements
- PHP 8.2+ with the `pdo_pgsql` and `pgsql` extensions enabled
- Composer
- PostgreSQL
- Git

## Setup Instructions

1. **Clone the repository**
   ```bash
   git clone https://github.com/Xel-na/LexGwapo-app.git
   cd LexGwapo-app
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Create the environment file**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   (On macOS/Linux use `cp .env.example .env`.)

4. **Create an empty PostgreSQL database** named `library_log`
   (using pgAdmin or `psql`).

5. **Configure the database in `.env`**
   ```
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=library_log
   DB_USERNAME=postgres
   DB_PASSWORD=your_password
   ```

6. **Run the migrations and seed sample data**
   ```bash
   php artisan migrate --seed
   ```

7. **Start the server**
   ```bash
   php artisan serve
   ```
   Open http://127.0.0.1:8000

## Screenshots

### Books List
![Books list](Docs/Screenshots/books-index.png)

### Add Book
![Add book](Docs/Screenshots/book-create.png)

### Book Details and Borrowing History
![Book details](Docs/Screenshots/book-show.png)

### Borrow a Book
![Borrow form](Docs/Screenshots/borrow-form.png)

### Borrowing Log
![Borrowing log](Docs/Screenshots/borrowing-log.png)

### Filtered by Overdue
![Overdue filter](Docs/Screenshots/borrowing-filter.png)