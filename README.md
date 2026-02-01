# Uganda Police Case Management System (PCMS)

A comprehensive web-based case management system for Uganda Police Force with role-based access control.

## Features

- **Multi-Role System**: Admin, DPC, Sergeant, Officer, and Citizen portals
- **Case Management**: Create, assign, track, and update cases
- **Access Control**: Citizens can request access to restricted cases
- **Notifications**: Real-time updates and messaging system
- **Evidence Upload**: Secure file upload for case evidence
- **Search & Filter**: Advanced case search capabilities
- **Uganda Police Theme**: Official navy blue and gold color scheme

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- XAMPP/WAMP (for local development)

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/uganda-police-case-management.git
   cd uganda-police-case-management
   ```

2. **Database Setup**
   - Import the SQL file: `database/pcms_database.sql`
   - Update database credentials in `CONFIG_db/db_connect.php`

3. **Configuration**
   ```php
   // CONFIG_db/db_connect.php
   $servername = "localhost";
   $username = "your_db_username";
   $password = "your_db_password";
   $dbname = "pcms_database";
   ```

4. **File Permissions**
   - Ensure `uploads/` folder has write permissions
   - Set appropriate permissions for evidence files

## Default Login Credentials

### Admin
- Email: admin@police.go.ug
- Password: admin123

### DPC (District Police Commander)
- Email: dpc@police.go.ug
- Password: dpc123

### Sergeant
- Email: sergeant@police.go.ug
- Password: sergeant123

### Officer
- Email: officer@police.go.ug
- Password: officer123

### Citizen
- NIN: CM123456789
- Password: citizen123

## Project Structure

```
POLICE_MGT/
├── Admin/              # Admin dashboard and management
├── DPC/               # District Police Commander portal
├── sEARGENT/          # Sergeant portal
├── OFFICER/           # Officer portal
├── Citizen/           # Citizen portal
├── CONFIG_db/         # Database configuration
├── ASSETS/            # CSS, JS, and static files
├── uploads/           # File upload directory
└── includes/          # Shared components and guards
```

## Key Features by Role

### Admin
- Manage all users and roles
- Assign cases to officers
- View system-wide statistics
- Transfer cases between districts

### DPC (District Police Commander)
- Manage district-level cases
- Assign officers within district
- Approve case transfers
- Monitor district performance

### Sergeant
- Create and manage station cases
- Request case assignments
- Message DPC for approvals
- Monitor station activities

### Officer
- View assigned cases
- Update case progress
- Upload evidence files
- Receive notifications

### Citizen
- Search public cases
- Request access to restricted cases
- View approved case details
- Receive status notifications

## Security Features

- Role-based access control
- Session management
- SQL injection prevention (prepared statements)
- File upload validation
- Password hashing (bcrypt)

## Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Styling**: Custom CSS with Uganda Police theme
- **Charts**: Chart.js for analytics
- **Icons**: Unicode emojis and custom icons

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/new-feature`)
3. Commit changes (`git commit -am 'Add new feature'`)
4. Push to branch (`git push origin feature/new-feature`)
5. Create Pull Request




