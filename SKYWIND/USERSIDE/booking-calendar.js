// Store booked appointments
let bookedAppointments = [];

// Service duration in minutes (1.5 hours)
const SERVICE_DURATION = 90;

// Load booked appointments from database
async function loadBookedAppointments() {
    try {
        const response = await fetch('get_bookings.php');
        if (response.ok) {
            bookedAppointments = await response.json();
        } else {
            console.error('Failed to load bookings');
            bookedAppointments = [];
        }
    } catch (error) {
        console.error('Error loading bookings:', error);
        bookedAppointments = [];
    }
    initializeFlatpickr();
}

// Save booking to database
async function saveBooking(formData) {
    const response = await fetch("save_booking.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(formData)
    });

    const result = await response.json();

    if (result.status !== "success") {
        throw new Error(result.message || "Booking failed");
    }

    return result;
}

// Check if a time slot conflicts with existing bookings
function isTimeSlotAvailable(selectedDateTime) {
    const selectedTime = new Date(selectedDateTime);
    const selectedEnd = new Date(selectedTime.getTime() + SERVICE_DURATION * 60000);
    
    for (const bookedDateTimeStr of bookedAppointments) {
        const bookedTime = new Date(bookedDateTimeStr);
        const bookedEnd = new Date(bookedTime.getTime() + SERVICE_DURATION * 60000);
        
        // Check if time slots overlap
        if (selectedTime < bookedEnd && selectedEnd > bookedTime) {
            return false; 
        }
    }
    
    return true;
}

// Initialize Flatpickr calendar
function initializeFlatpickr() {
    flatpickr("#appointment-datetime", {
        enableTime: true,
        dateFormat: "Y-m-d h:i K",
        time_24hr: false,
        minDate: "today",
        minuteIncrement: 30, 
        minTime: "06:00", 
        maxTime: "18:00", 
        
        // Disable times that would conflict with existing bookings
        disable: [
            function(date) {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                const hours = String(date.getHours()).padStart(2, '0');
                const minutes = String(date.getMinutes()).padStart(2, '0');
                const formatted = `${year}-${month}-${day} ${hours}:${minutes}`;
                
                // Check if this time slot would conflict with any booking
                return !isTimeSlotAvailable(formatted);
            }
        ],
        
        // Additional validation on time change
        onChange: function(selectedDates, dateStr, instance) {
            if (selectedDates.length > 0) {
                const selectedTime = selectedDates[0];
                const hours = selectedTime.getHours();
                
                // Ensure time is within business hours
                if (hours < 6 || hours >= 18) {
                    alert('Please select a time between 6:00 AM and 6:00 PM');
                    instance.clear();
                    return;
                }
                
                // Check if selected time would allow for full service duration
                const endTime = new Date(selectedTime.getTime() + SERVICE_DURATION * 60000);
                const endHours = endTime.getHours();
                
                if (endHours > 18 || (endHours === 18 && endTime.getMinutes() > 0)) {
                    alert(`Service takes 1.5 hours. Last booking slot is 4:30 PM to end by 6:00 PM.`);
                    instance.clear();
                    return;
                }
            }
        }
    });
}


loadBookedAppointments();

function showSuccessModal() {
    document.getElementById('successModal').classList.add('show');
}

function closeModal() {
    document.getElementById('successModal').classList.remove('show');
}

document.getElementById('successModal').addEventListener('click', function(e) {
    if (e.target.id === 'successModal') {
        closeModal();
    }
});

document.querySelector('.content form').addEventListener('submit', async function(e) {
    e.preventDefault(); 
    
    // Get form data - FIXED FIELD NAMES TO MATCH PHP
    const formData = {
        name: document.getElementById("name").value.trim(),
        email: document.getElementById("email").value.trim(),
        contact: document.getElementById("contact").value.trim(),
        address: document.getElementById("address").value.trim(),
        service: document.getElementById("service").value,
        units: document.getElementById("units").value,
        aircontype: document.getElementById("aircontype").value,
        date_time: document.getElementById("appointment-datetime").value,
        note: document.getElementById("note").value.trim()
    };

    if (!formData.name || !formData.email || !formData.contact) {
        alert("Please complete all required fields.");
        return;
    }
    
    if (!formData.date_time) {
        alert('Please select an appointment date and time.');
        return;
    }
    
    const selectedDateTime = new Date(formData.date_time);
    const hours = selectedDateTime.getHours();
    
    if (hours < 6 || hours >= 18) {
        alert('Appointments must be between 6:00 AM and 6:00 PM.');
        return;
    }
    
    // Check if the end time would exceed business hours
    const endTime = new Date(selectedDateTime.getTime() + SERVICE_DURATION * 60000);
    const endHours = endTime.getHours();
    
    if (endHours > 18 || (endHours === 18 && endTime.getMinutes() > 0)) {
        alert('This time slot would exceed business hours (6:00 PM). Please select an earlier time.');
        return;
    }
    
    // Check if time slot is available (no conflicts with existing bookings)
    if (!isTimeSlotAvailable(formData.date_time)) {
        alert('This time slot conflicts with an existing booking. Please select another time.');
        return;
    }
    
    try {
        // Save to database
        await saveBooking(formData);
        showSuccessModal();
        
        // Reset the form after submission
        this.reset();
        
        // Reload bookings to update calendar
        await loadBookedAppointments();
        
    } catch (error) {
        alert('Failed to book appointment: ' + error.message);
    }
});