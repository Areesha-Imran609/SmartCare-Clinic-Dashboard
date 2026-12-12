
# SmartCare Clinic Admin Dashboard

## Project Overview
SmartCare is a clinic administration dashboard project.
This repository contains a Python-based sample data
generator for managing fictional patient, doctor,
and appointment records.

## Features
- 40 fictional patient records
- 8 fictional doctors
- 60 upcoming appointments
- Appointment dates covering the next 14 days
- JSON data storage

## Technologies Used
- Python 3
- Faker Library
- JSON
- Git and GitHub
- Visual Studio Code

## Project Structure
SmartCare-Dashboard/
├── data/
│   └── clinic_data.json
├── generate_data.py
├── README.md
└── .gitignore

## Installation
Install Python 3 and Faker.

Run:
pip install Faker

## How to Run
Open the project folder in VS Code.

Execute:
python generate_data.py

The generated sample data will be saved in:
data/clinic_data.json

## Data Information
All generated records are fictional.
No real patient information is used.

## Project Purpose
The sample data will be used for developing
the SmartCare Clinic Admin Dashboard.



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
