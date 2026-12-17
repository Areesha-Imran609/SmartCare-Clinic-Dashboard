// Load clinic data from JSON file
document.addEventListener("DOMContentLoaded", loadDashboard);

async function loadDashboard() {
    try {
        const response = await fetch("data/clinic_data.json");

        if (!response.ok) {
            throw new Error("Unable to load clinic data");
        }

        const data = await response.json();

        const patients = data.patients;
        const doctors = data.doctors;
        const appointments = data.appointments;

        // Get today's date
        const today = new Date();
        const todayDate = [
            today.getFullYear(),
            String(today.getMonth() + 1).padStart(2, "0"),
            String(today.getDate()).padStart(2, "0")
        ].join("-");

        // Count today's appointments
        const todayAppointments = appointments.filter(
            appointment => appointment.date === todayDate
        );

        // Count cancelled appointments this week
        const weekStart = new Date(today);
        weekStart.setDate(today.getDate() - ((today.getDay() + 6) % 7));
        weekStart.setHours(0, 0, 0, 0);

        const weekEnd = new Date(weekStart);
        weekEnd.setDate(weekStart.getDate() + 7);

        const cancelledAppointments = appointments.filter(appointment => {
            const appointmentDate = new Date(
                appointment.date + "T00:00:00"
            );

            return (
                appointment.status.toLowerCase() === "cancelled" &&
                appointmentDate >= weekStart &&
                appointmentDate < weekEnd
            );
        });

        // Count doctors with appointments today
        const doctorsOnDuty = new Set(
            todayAppointments
                .filter(a => a.status.toLowerCase() !== "cancelled")
                .map(a => a.doctor_id)
        ).size;

        // Update summary cards
        document.getElementById("totalPatients").textContent =
            patients.length;

        document.getElementById("todayAppointments").textContent =
            todayAppointments.length;

        document.getElementById("doctorsOnDuty").textContent =
            doctorsOnDuty;

        document.getElementById("cancelledAppointments").textContent =
            cancelledAppointments.length;

        // Update doctors card description
        document.querySelector("#doctorsOnDuty")
            .parentElement.querySelector("span").textContent =
            "With appointments today";

        // Create patient and doctor lookup
        const patientNames = {};
        patients.forEach(patient => {
            patientNames[patient.patient_id] = patient.name;
        });

        const doctorNames = {};
        doctors.forEach(doctor => {
            doctorNames[doctor.doctor_id] = doctor.name;
        });

        // Display latest 8 appointments
        const recentAppointments = [...appointments]
            .sort((a, b) => {
                return (
                    a.date + a.time
                ).localeCompare(b.date + b.time);
            })
            .slice(0, 8);

        const tableBody = document.getElementById("recentAppointments");

        tableBody.innerHTML = recentAppointments.map(appointment => {

            const statusClass = appointment.status.toLowerCase();

            return `
                <tr>
                    <td>${patientNames[appointment.patient_id] || "Unknown"}</td>
                    <td>${doctorNames[appointment.doctor_id] || "Unknown"}</td>
                    <td>${appointment.date}</td>
                    <td>${appointment.time}</td>
                    <td>${appointment.reason}</td>
                    <td>
                        <span class="status-badge ${statusClass}">
                            ${appointment.status}
                        </span>
                    </td>
                </tr>
            `;
        }).join("");

    } catch (error) {
        console.error("Dashboard Error:", error);

        document.getElementById("recentAppointments").innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-danger">
                    Unable to load clinic data.
                </td>
            </tr>
        `;
    }
}