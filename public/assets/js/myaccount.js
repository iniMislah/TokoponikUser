// URL API
const apiPostUrl = "http://127.0.0.1:8000/api/auth/addresses/store"; // Endpoint POST
const apiGetUrl = "http://127.0.0.1:8000/api/auth/addresses"; // Endpoint GET

// Ambil token autentikasi dari localStorage
const token = localStorage.getItem("token");

// Periksa apakah token tersedia
if (!token) {
    alert("Authentication token is missing. Please log in.");
    window.location.href = "/login"; // Redirect ke halaman login
}

// Fungsi validasi data alamat
function validateAddress(address) {
    for (const [key, value] of Object.entries(address)) {
        if (!value || value.trim() === "") {
            return `Field "${key.replace("_", " ")}" is required.`;
        }
    }
    return null; // Tidak ada error
}

// Fungsi untuk menambahkan alamat (POST)
async function addAddress(newAddress) {
    try {
        const response = await fetch(apiPostUrl, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Authorization": `Bearer ${token}`
            },
            body: JSON.stringify(newAddress)
        });

        const data = await response.json();

        if (response.ok && data.status === 201) {
            alert("Address added successfully!");
            fetchAddresses(); // Refresh data setelah menambahkan alamat
        } else if (response.status === 400 && data.errors) {
            // Tampilkan error validasi dari backend
            let errorMessage = "Validation errors:\n";
            for (const [field, messages] of Object.entries(data.errors)) {
                errorMessage += `${field.replace("_", " ")}: ${messages.join(", ")}\n`;
            }
            alert(errorMessage);
        } else if (response.status === 401) {
            alert("Authentication failed. Please log in again.");
            localStorage.removeItem("token");
            window.location.href = "/login";
        } else {
            console.error("Error response:", data);
            alert(data.message || "Failed to add address. Please try again later.");
        }
    } catch (error) {
        console.error("Error adding address:", error);
        alert("An error occurred while adding the address. Please try again later.");
    }
}

// Fungsi untuk mengambil data alamat (GET)
async function fetchAddresses() {
    try {
        const response = await fetch(apiGetUrl, {
            method: "GET",
            headers: {
                "Content-Type": "application/json",
                "Authorization": `Bearer ${token}`
            }
        });

        const data = await response.json();

        if (response.ok) {
            renderAddresses(data); // Render data ke UI
        } else if (response.status === 401) {
            alert("Authentication failed. Please log in again.");
            localStorage.removeItem("token");
            window.location.href = "/login";
        } else if (response.status === 404) {
            alert("API endpoint not found. Please check the URL.");
        } else {
            console.error("Error response:", data);
            alert(data.message || "Failed to fetch addresses. Please try again later.");
        }
    } catch (error) {
        console.error("Error fetching addresses:", error);
        alert("An error occurred while fetching addresses. Please try again later.");
    }
}

// Fungsi untuk render data ke UI
function renderAddresses(data) {
    const container = document.getElementById("address-container");

    // Pastikan kontainer tersedia
    if (!container) {
        console.error("Address container not found in the DOM.");
        return;
    }

    // Bersihkan kontainer sebelum render ulang
    container.innerHTML = "";

    // Render data alamat
    if (data && data.length > 0) {
        data.forEach((address) => {
            const addressItem = document.createElement("div");
            addressItem.className = "address-item";
            addressItem.innerHTML = `
                <h3>${address.receiver_name}</h3>
                <p>${address.address}</p>
                <p>${address.subdistrict}, ${address.district}, ${address.province}, ${address.post_code}</p>
                <p>${address.note ? `Note: ${address.note}` : ""}</p>
            `;
            container.appendChild(addressItem);
        });
    } else {
        container.innerHTML = "<p>No addresses found.</p>";
    }
}

// Tangani form submit untuk menambahkan alamat
// document.getElementById("address-form").addEventListener("submit", function (e) {
//     e.preventDefault();

//     // Ambil data dari form
//     const newAddress = {
//         receiver_name: document.getElementById("billingFirstName").value + " " + document.getElementById("billingLastName").value,
//         address: document.getElementById("billingStreet").value,
//         district: document.getElementById("billingCity").value,
//         subdistrict: document.getElementById("billingSubdistrict").value,
//         province: document.getElementById("billingProvince").value,
//         post_code: document.getElementById("billingZip").value,
//         note: document.getElementById("billingNote").value,
//     };

//     // Validasi data sebelum dikirim
//     // const validationError = validateAddress(newAddress);
//     // if (validationError) {
//     //     alert(validationError);
//     //     return;
//     // }

//     // Panggil fungsi untuk menambahkan alamat
//     addAddress(newAddress);
// });

// Panggil fungsi untuk mengambil data saat halaman dimuat
document.addEventListener("DOMContentLoaded", fetchAddresses);
