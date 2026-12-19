// Load appointments when page opens
document.addEventListener("DOMContentLoaded", function () {

    const tableBody = document.getElementById("appointmentsTable");
    const searchInput = document.getElementById("appointmentSearch");
    const statusFilter = document.getElementById("statusFilter");
    const appointmentCount = document.getElementById("appointmentCount");

    let allAppointments = [];

    // Fetch clinic data from JSON file
    fetch("data/clinic_data.json")
        .then(response => {
            if (!response.ok) {
                throw new Error("Unable to load clinic data");
            }
            return response.json();
        })
        .then(data => {

            const patients = data.patients;
            const doctors = data.doctors;

            // Connect appointment IDs with patient and doctor details
            allAppointments = data.appointments.map(appointment => {

                const patient = patients.find(
                    p => p.patient_id === appointment.patient_id
                );

                const doctor = doctors.find(
                    d => d.doctor_id === appointment.doctor_id
                );

                return {
                    ...appointment,
                    patientName: patient ? patient.name : "Unknown Patient",
                    doctorName: doctor ? doctor.name : "Unknown Doctor",
                    specialty: doctor ? doctor.specialty : "N/A"
                };

            });

            displayAppointments(allAppointments);

        })
        .catch(error => {
            console.error(error);

            tableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-danger">
                        Unable to load appointments. Please check the JSON file.
                    </td>
                </tr>
            `;

            appointmentCount.textContent = "0 Appointments";
        });


    // Display appointments in table
    function displayAppointments(appointments) {

        tableBody.innerHTML = "";

        appointmentCount.textContent =
            appointments.length + " Appointments";

        if (appointments.length === 0) {

            tableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center">
                        No appointments found.
                    </td>
                </tr>
            `;

            return;
        }

        appointments.forEach(appointment => {

            let badgeClass = "bg-secondary";

            if (appointment.status === "Confirmed") {
                badgeClass = "bg-success";
            }
            else if (appointment.status === "Pending") {
                badgeClass = "bg-warning text-dark";
            }
            else if (appointment.status === "Scheduled") {
                badgeClass = "bg-primary";
            }
            else if (appointment.status === "Cancelled") {
                badgeClass = "bg-danger";
            }

            const row = document.createElement("tr");

            const values = [
                appointment.date,
                appointment.time,
                appointment.patientName,
                appointment.doctorName,
                appointment.specialty
            ];

            values.forEach(value => {
                const cell = document.createElement("td");
                cell.textContent = value;
                row.appendChild(cell);
            });

            const statusCell = document.createElement("td");
            const badge = document.createElement("span");

            badge.className = `badge ${badgeClass}`;
            badge.textContent = appointment.status;

            statusCell.appendChild(badge);
            row.appendChild(statusCell);

            tableBody.appendChild(row);

        });

    }


    // Search and status filtering
    function filterAppointments() {

        const searchValue = searchInput.value.toLowerCase().trim();
        const selectedStatus = statusFilter.value;

        const filteredAppointments = allAppointments.filter(appointment => {

            const matchesSearch =
                appointment.patientName.toLowerCase().includes(searchValue) ||
                appointment.doctorName.toLowerCase().includes(searchValue);

            const matchesStatus =
                selectedStatus === "All" ||
                appointment.status === selectedStatus;

            return matchesSearch && matchesStatus;

        });

        displayAppointments(filteredAppointments);

    }


    // Search by patient or doctor
    searchInput.addEventListener("input", filterAppointments);

    // Filter by appointment status
    statusFilter.addEventListener("change", filterAppointments);

});