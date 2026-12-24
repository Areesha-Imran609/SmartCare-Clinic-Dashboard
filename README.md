# SmartCare Clinic Admin Dashboard

## Project Overview
SmartCare is a responsive clinic administration dashboard designed to help manage clinic information, patient records, doctors, and appointments.

This project includes a responsive dashboard interface and a Python-based sample data generator for creating fictional clinic records.

## Features
- Responsive clinic admin dashboard
- Desktop and mobile-friendly layout
- Interactive mobile sidebar
- 40 fictional patient records
- 8 fictional doctors
- 60 upcoming appointments
- Appointment dates covering the next 14 days
- JSON data storage

## Technologies Used
- HTML5
- CSS3
- Python 3
- Faker Library
- JSON
- Git and GitHub
- Visual Studio Code

## Project Structure

```text
SmartCare-Dashboard/
├── screenshots/
│   ├── desktop-view.png
│   └── mobile-view.png
├── data/
│   └── clinic_data.json
├── index.html
├── style.css
├── generate_data.py
├── README.md
└── .gitignore
```

## Installation

Install Python 3 and Faker.

Run:

```bash
pip install Faker
```

## How to Run

1. Open the project folder in VS Code.
2. Open `index.html` in your browser to view the dashboard.
3. To generate sample clinic data, run:

```bash
python generate_data.py
```

The generated sample data will be saved in:

`data/clinic_data.json`

## Screenshots

### Desktop View

![Desktop Dashboard](screenshots/desktop-view.png)

### Mobile View

![Mobile Dashboard](screenshots/mobile-view.png)

## Data Information

All generated records are fictional. No real patient information is used.

## Data Dictionary

The generated clinic data is stored in `data/clinic_data.json`. It contains three types of records: Patients, Doctors, and Appointments.

### 1. Patients

| Field | Description |
|---|---|
| patient_id | Unique ID assigned to each patient |
| name | Full name of the patient |
| email | Patient's email address |
| phone | Patient's contact number |
| date_of_birth | Patient's date of birth |
| gender | Patient's gender |
| address | Patient's residential address |

### 2. Doctors

| Field | Description |
|---|---|
| doctor_id | Unique ID assigned to each doctor |
| name | Full name of the doctor |
| specialty | Doctor's medical specialty |
| email | Doctor's email address |
| phone | Doctor's contact number |

### 3. Appointments

| Field | Description |
|---|---|
| appointment_id | Unique ID assigned to each appointment |
| patient_id | ID of the patient attending the appointment |
| doctor_id | ID of the doctor assigned to the appointment |
| date | Appointment date |
| time | Appointment time |
| reason | Reason for the appointment |
| status | Current appointment status |

**Note:** All records are fictional sample data generated using Python Faker. No real patient information is used.

## Project Purpose

The purpose of this project is to develop a clean, responsive clinic administration dashboard with sample data to demonstrate basic frontend development and clinic data management.

## Patient Appointments Page

Created a separate patient appointments page (`appointments.html`) using the existing clinic data.

### Features
- Displays patient appointments with doctor details.
- Search appointments by patient or doctor name.
- Filter appointments by status.
- Shows appointment count.
- Responsive layout for desktop and mobile screens.

### Screenshots
### Desktop View
![Appointments Desktop View](screenshots/appointments-desktop.png)

### Mobile View
![Appointments Mobile View](screenshots/appointments-mobile.png)

## Testing Checklist

The following checks have been performed manually in the browser to verify the SmartCare dashboard.

| # | Test Check                      | Expected Result                          | Result |
| - | ------------------------------- | ---------------------------------------- | ------ |
| 1 | Open the dashboard              | Dashboard loads without errors.          | PASS |
| 2 | Check sidebar navigation        | Sidebar links work correctly.             | PASS |
| 3 | Check sidebar on mobile         | Sidebar opens and closes on small screens. | PASS |
| 4 | Check header at 375px width     | Header remains usable on mobile.          | PASS |
| 5 | Check summary cards             | Summary numbers load from JSON data.      | PASS |
| 6 | Check appointments table        | Appointment records display correctly.    | PASS |
| 7 | Test appointment filters        | Filters show matching records.            | PASS |
| 8 | Check appointment status badges | Correct status badges are displayed.      | PASS |
| 9 | Refresh the dashboard           | Data loads again without errors.          | PASS |

All nine tests passed successfully during manual browser testing.

## Project Handover – Next Steps

The SmartCare dashboard currently uses sample clinic data stored in `data/clinic_data.json`.

### Next Development Steps

The next developer should continue by building a dedicated Patient Records page.

- Display patient records from the sample data.
- Add search and filtering options for patients.
- Add functionality to view individual patient details.
- Implement adding, editing and deleting patient records.
- Connect patient records to a database or backend API for permanent storage.
- Validate patient information before saving changes.

These improvements will help move the dashboard from sample data to a more complete clinic management system.

## Demo Recording

A short screen recording demonstrating the SmartCare dashboard, appointments page, filters and responsive layout is available here:

**Recording Link:** [https://youtu.be/xr8efoHiCfs]