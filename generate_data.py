
import json
import random
from pathlib import Path
from datetime import date, timedelta
from faker import Faker

# Initialize Faker
fake = Faker()
random.seed(42)
Faker.seed(42)

# Create data folder
DATA_DIR = Path("data")
DATA_DIR.mkdir(exist_ok=True)

# Generate 40 fictional patients
patients = []

for i in range(40):
    patients.append({
        "patient_id": f"P{i + 1:03}",
        "name": fake.name(),
        "email": fake.email(),
        "phone": fake.phone_number(),
        "date_of_birth": fake.date_of_birth(
            minimum_age=1,
            maximum_age=85
        ).isoformat(),
        "gender": random.choice(["Male", "Female"]),
        "address": fake.address().replace("\n", ", ")
    })

# Generate 8 fictional doctors
specialties = [
    "Cardiology",
    "Dermatology",
    "Neurology",
    "Pediatrics",
    "Orthopedics",
    "Dentistry",
    "General Medicine",
    "Gynecology"
]

doctors = []

for i in range(8):
    doctors.append({
        "doctor_id": f"D{i + 1:03}",
        "name": fake.name(),
        "specialty": specialties[i],
        "email": fake.email(),
        "phone": fake.phone_number()
    })

# Generate 60 upcoming appointments
appointments = []

appointment_reasons = [
    "Regular Checkup",
    "Follow-up Visit",
    "General Consultation",
    "Dental Checkup",
    "Health Screening",
    "Routine Examination"
]

statuses = [
    "Scheduled",
    "Confirmed",
    "Pending",
    "Cancelled"
]

start_date = date.today() + timedelta(days=1)

for i in range(60):
    appointment_date = start_date + timedelta(
        days=random.randint(0, 13)
    )

    appointments.append({
        "appointment_id": f"A{i + 1:03}",
        "patient_id": random.choice(patients)["patient_id"],
        "doctor_id": random.choice(doctors)["doctor_id"],
        "date": appointment_date.isoformat(),
        "time": f"{random.randint(9, 16):02}:{random.choice([0, 30]):02}",
        "reason": random.choice(appointment_reasons),
        "status": random.choice(statuses)
    })

# Store all records
clinic_data = {
    "patients": patients,
    "doctors": doctors,
    "appointments": appointments
}

# Save JSON file
output_file = DATA_DIR / "clinic_data.json"

with open(output_file, "w", encoding="utf-8") as file:
    json.dump(clinic_data, file, indent=4)

print("SmartCare sample data generated successfully!")
print(f"Patients: {len(patients)}")
print(f"Doctors: {len(doctors)}")
print(f"Appointments: {len(appointments)}")
print(f"File saved at: {output_file}")
