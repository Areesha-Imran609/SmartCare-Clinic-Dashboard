# SmartCare Patient Records Module

## Project Overview

The Patient Records Module is a PHP and MySQL-based system developed to manage clinic patient information. It allows users to add, view, update, search, filter, and delete patient records.

## Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- XAMPP
- PDO

## Project Structure

```text
patient-records/
│
├── database/
│   └── schema.sql
│
├── Database.php
├── Patient.php
├── index.php
├── view.php
├── edit.php
├── delete.php
├── seed_patients.php
├── test_connection.php
├── test_patient.php
└── README.md
```

## Features

- Add new patient records.
- View individual patient details.
- Display all patient records.
- Edit existing patient information.
- Delete patient records with confirmation.
- Search patients by name.
- Filter patients by Active and Inactive status.
- Reset search and filter options.
- Validate patient information.
- Generate fictional sample patient records.
- Use PDO prepared statements for database queries.
- Display success and error messages.

## Database Setup

1. Start Apache and MySQL using XAMPP.
2. Open phpMyAdmin.
3. Create a database named `smartcare_db`.
4. Import the `database/schema.sql` file.
5. Check the database credentials in `Database.php`.

## Sample Data

The `seed_patients.php` script generates fictional sample patient records.

Run the following command from the `patient-records` directory:

```powershell
C:\xampp\php\php.exe seed_patients.php
```

The script checks the existing patient count and generates records only when needed.

## Run the Project

Start the PHP development server from the main project directory:

```powershell
C:\xampp\php\php.exe -S localhost:8000
```

Open the following URL in your browser:

```text
http://localhost:8000/patient-records/index.php
```

Make sure MySQL is running in XAMPP.

## Testing

The following functionalities were tested manually in the browser:

1. Database connection and patient records display.
2. Add a new patient.
3. View individual patient details.
4. Edit existing patient information.
5. Delete a patient record.
6. Search patients by name.
7. Filter patients by Active status.
8. Filter patients by Inactive status.
9. Reset search and filter options.
10. Display success messages after adding, updating, and deleting records.

### PHP Syntax Check

All nine PHP files were checked using the PHP command-line syntax checker.

**Result:** No syntax errors detected in all nine PHP files.

## Security and Validation

- PDO prepared statements are used for database queries.
- Patient input fields are validated before saving.
- Invalid patient information is rejected.
- Patient IDs are checked before update and delete operations.
- Database errors are logged instead of displaying technical details to users.

## Future Improvements

- Add pagination for large patient lists.
- Implement user authentication and role-based access.
- Add additional patient profile information.
- Improve patient record management with more advanced features.