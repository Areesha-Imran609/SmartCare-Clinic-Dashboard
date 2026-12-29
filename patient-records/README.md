# SmartCare Patient Records Module

## Project Overview

The Patient Records Module is a PHP and MySQL-based system developed for managing clinic patient information. It allows users to add, view, update, and delete patient records.

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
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
├── edit.php
├── delete.php
├── seed_patients.php
├── test_connection.php
├── test_patient.php
└── README.md
```

## Features

- Add new patient records.
- View all patient records.
- Edit existing patient information.
- Delete patient records with confirmation.
- Validate patient information.
- Generate 40 or more fictional sample patients.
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

The script checks the existing patient count and generates records only when needed. The database already contains 40 or more patients.

## Run the Project

Start the PHP development server using:

```powershell
C:\xampp\php\php.exe -S localhost:8000 -t D:\ezitech\SmartCare-Dashboard\patient-records
```

Open this URL in your browser:

```text
http://localhost:8000/index.php
```

## Testing

The following functionalities were tested successfully:

1. Database connection.
2. Add a new patient.
3. View all patient records.
4. Update patient information.
5. Delete patient records.
6. Delete confirmation message.
7. Empty field validation.
8. Invalid phone number validation.
9. Future date of birth validation.
10. Gender and status validation.
11. Sample data generation.
12. Display of 40 or more patient records.

## Security and Validation

- PDO prepared statements are used for database queries.
- Patient input fields are validated before saving.
- Invalid patient information is rejected.
- Patient IDs are checked before update and delete operations.

## Future Improvements

- Add search functionality for patient records.
- Add pagination for large patient lists.
- Add patient profile details.
- Implement user authentication and role-based access.