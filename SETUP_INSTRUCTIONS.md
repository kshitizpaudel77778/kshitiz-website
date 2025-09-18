# Kshitiz Portfolio Website - Setup Instructions

## Prerequisites
- Web server (Apache/Nginx)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Modern web browser

## Installation Steps

### 1. Download and Extract
1. Download the project files
2. Extract to your web server directory (e.g., `htdocs/kshitiz/`)

### 2. Database Setup
1. Create a new MySQL database named `kshitiz_portfolio`
2. Import the `database.sql` file:
```sql
   mysql -u root -p kshitiz_portfolio < database.sql