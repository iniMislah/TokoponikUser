@extends("layouts.base")
@section("head")

<div class="breadcrumb-block style-shared">
                <div class="breadcrumb-main bg-linear overflow-hidden">
                    <div class="container lg:pt-[134px] pt-24 pb-10 relative">
                        <div class="main-content w-full h-full flex flex-col items-center justify-center relative z-[1]">
                            <div class="text-content">
                                <div class="heading2 text-center">Checkout</div>
                                <div class="link flex items-center justify-center gap-1 caption1 mt-3">
                                    <a href="index.html">Homepage</a>
                                    <i class="ph ph-caret-right text-sm text-secondary2"></i>
                                    <div class="text-secondary2 capitalize">Checkout</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

<div class="checkout-block md:py-20 py-10">
            <div class="container">
                <div class="content-main flex max-lg:flex-col-reverse gap-y-10 justify-between">
                    <div class="left lg:w-1/2">
                        <div class="login bg-surface py-3 px-4 flex justify-between rounded-lg">
                            <div class="left flex items-center"><span class="text-on-surface-variant1 pr-4">Already have an account? </span><a href="/login" class="text-button text-on-surface hover-underline cursor-pointer hover:underline">Login</a></div>
                            <div class="right"><i class="ph ph-caret-down fs-20 cursor-pointer"></i></div>
                        </div>
                        <div class="form-login-block mt-3">
                            <form class="p-5 border border-line rounded-lg">
                                <div class="grid sm:grid-cols-2 gap-5">
                                    <div class="email">
                                        <input class="border-line px-4 pt-3 pb-3 w-full rounded-lg" id="username" type="email" placeholder="Username or email" required />
                                    </div>
                                    <div class="pass">
                                        <input class="border-line px-4 pt-3 pb-3 w-full rounded-lg" id="password" type="password" placeholder="Password" required />
                                    </div>
                                </div>
                                <div class="block-button mt-3">
                                    <a href="/login" class="button-main button-blue-hover">Login</a>
                                </div>
                            </form>
                        </div>
                        <div class="information mt-5">
                            <div class="heading5">Chooose Shipping Address:</div>
                            <div class="form-checkout mt-5">
                                <form>
                                    <div class="grid sm:grid-cols-2 gap-4 gap-y-5 flex-wrap">
                                    <div class="col-span-2">
                                            <select id="addressSelect" class="border-line px-4 py-3 w-full rounded mt-2">
                                                <!-- Options will be populated dynamically from API -->
                                            </select>
                                        </div>
                                        <div class="col-span-1 mt-3">
                                            <div id="addressDetails">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="payment-block md:mt-10 mt-6">
                                        <div class="heading5">Choose payment Option:</div>
                                        <div class="col-span-1">
                                            <label for="bankSelect"></label>
                                            <select id="bankSelect" class="border-line px-4 py-3 w-full rounded mt-2">
                                                <!-- Options will be populated dynamically from API -->
                                            </select>
                                        </div>
                                        <div class="col-span-2 mt-3">
                                            <div id="bankDetails">
                                                <p><strong>Nama Bank:</strong> <span id="namaBank"></span></p>
                                                <p><strong>Nomor Rekening:</strong> <span id="nomorRekening"></span></p>
                                                <p><strong>Atas Nama:</strong> <span id="atasNama"></span></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="upload-section mt-5">
                                        <div class="heading5">Masukan Bukti Pembayaran:</div>
                                        <div class="image-preview mb-4">
                                            <img id="preview-image" src="#" alt="Your Image" class="hidden w-full h-auto"/>
                                        </div>
                                        <input type="file" id="image-upload" class="mb-4" accept="image/*" onchange="previewImage(event)">
                                        <div class="button-group flex gap-4">
                                            <button type="button" class="btn btn-secondary"><strong>Back</strong></button>
                                            <button type="submit" id="upload-button" class="btn btn-primary"><strong>Save</strong></button>
                                        </div>
                                    </div>
                                    <button
                                    id="paymentButton"
                                    class="w-full bg-black text-white py-3 px-6 rounded-lg transition duration-200 active:bg-green-500 focus:outline-none"
                                    type="button">Pay Now</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="right lg:w-5/12">
                        <div class="checkout-block">
                            <div class="heading5 pb-3">Your Order</div>
                            <div id="checkout-items"></div>
                            <div class="total-block py-5 flex justify-between border-b border-line">
                                <div class="text-title">Subtotal</div>
                                <div class="text-title">Rp<span class="total-product" id="subtotal">0</span><span>.00</span></div>
                            </div>
                            <div class="total-cart-block pt-4 pb-4 flex justify-between">
                                <div class="heading5">Total</div>
                                <div class=""><span class="heading5">Rp</span><span class="total-cart heading5" id="total-price">0</span><span class="heading5">.00</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection
@section('js')
<script>
document.addEventListener("DOMContentLoaded", () => {
    displayCheckoutItems();
    fetchBankOptions();
    fetchAddresses();
    setupPaymentListener();
    setupProofUploadListener();
});

// Fungsi untuk memformat angka ke dalam format Rupiah
function formatRupiah(amount) {
    return amount.toLocaleString("id-ID");
}

// Fungsi untuk menampilkan item checkout
function displayCheckoutItems() {
    const cart = JSON.parse(localStorage.getItem("cart")) || [];
    const checkoutItemsContainer = document.getElementById("checkout-items");
    let subtotal = 0;

    checkoutItemsContainer.innerHTML = ""; // Bersihkan elemen sebelumnya

    cart.forEach(item => {
        subtotal += item.price * item.quantity;

        const itemElement = document.createElement("div");
        itemElement.classList.add("checkout-item");
        itemElement.innerHTML = `
            <div class="flex justify-between items-center py-2">
                <div class="w-2/3">${item.name} (x${item.quantity})</div>
                <div class="w-1/3 text-right">${formatRupiah(item.price * item.quantity)}</div>
            </div>
        `;
        checkoutItemsContainer.appendChild(itemElement);
    });

    document.getElementById("subtotal").innerText = formatRupiah(subtotal);
    document.getElementById("total-price").innerText = formatRupiah(subtotal); // Menggunakan subtotal sebagai grand total
}

// Fungsi untuk mendapatkan daftar bank dari API
async function fetchBankOptions() {
    try {
        const token = localStorage.getItem("token");
        if (!token) {
            alert("Authorization token is missing. Please log in.");
            return;
        }

        const response = await fetch('http://127.0.0.1:8000/api/auth/banks', {
            method: 'GET',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
            }
        });

        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

        const result = await response.json();

        if (result.status === 200 && Array.isArray(result.data)) {
            populateBankOptions(result.data);
        } else {
            console.error("API did not return expected data:", result.message);
        }
    } catch (error) {
        console.error("Error fetching bank data:", error);
    }
}

function populateBankOptions(banks) {
    const bankSelect = document.getElementById('bankSelect');
    bankSelect.innerHTML = '<option value="" style="font-weight: bold;">Select Bank</option>';

    banks.forEach(bank => {
        const option = document.createElement('option');
        option.value = bank.id;
        option.textContent = bank.bank_name;
        option.dataset.ownerName = bank.owner_name;
        option.dataset.number = bank.number;
        bankSelect.appendChild(option);
    });

    bankSelect.addEventListener('change', displayBankDetails);
}

function displayBankDetails() {
    const bankSelect = document.getElementById('bankSelect');
    const selectedOption = bankSelect.options[bankSelect.selectedIndex];

    const namaBank = selectedOption.textContent || '-';
    const nomorRekening = selectedOption.dataset.number || '-';
    const atasNama = selectedOption.dataset.ownerName || '-';

    document.getElementById('namaBank').textContent = namaBank;
    document.getElementById('nomorRekening').textContent = nomorRekening;
    document.getElementById('atasNama').textContent = atasNama;
}

// Fungsi untuk mendapatkan daftar alamat dari API
async function fetchAddresses() {
    try {
        const token = localStorage.getItem('token');

        const response = await fetch('http://127.0.0.1:8000/api/auth/addresses', {
            method: 'GET',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
            },
        });

        const data = await response.json();

        if (response.ok && Array.isArray(data.data)) {
            populateAddressSelect(data.data);
        } else {
            console.error('Failed to fetch addresses:', data.message);
            alert('Failed to load addresses. Please try again later.');
        }
    } catch (error) {
        console.error('Error fetching addresses:', error);
        alert('An error occurred while fetching addresses.');
    }
}

function populateAddressSelect(addresses) {
    const addressSelect = document.getElementById('addressSelect');
    addressSelect.innerHTML = '<option value="" style="font-weight: bold;">Select Address</option>';

    addresses.forEach((address) => {
        const option = document.createElement('option');
        option.value = address.id;
        option.textContent = `${address.receiver_name} - ${address.address}`;
        addressSelect.appendChild(option);
    });

    addressSelect.addEventListener('change', (event) => {
        const selectedId = event.target.value;
        const selectedAddress = addresses.find((addr) => addr.id == selectedId);
        displayAddressDetails(selectedAddress);
    });
}

function displayAddressDetails(address) {
    const addressDetails = document.getElementById('addressDetails');

    if (address) {
        const { receiver_name, note, province, district, subdistrict, post_code, address: street } = address;

        addressDetails.innerHTML = `
            <div class="address-header">
                <span><strong>${receiver_name}</strong></span>
                <span class="badge">${note || '-'}</span>
            </div>
            <p class="phone">${province}, ${district}, ${subdistrict}, ${post_code}</p>
            <p class="address">${street}</p>
        `;
    } else {
        addressDetails.innerHTML = '<p>No address selected.</p>';
    }
}

function setupPaymentListener() {
    const paymentButton = document.getElementById('paymentButton');

    paymentButton.addEventListener('click', async () => {
        const cart = JSON.parse(localStorage.getItem("cart")) || [];
        const selectedAddressId = document.getElementById('addressSelect').value;
        const selectedBankId = document.getElementById('bankSelect').value;

        if (!cart.length) {
            alert('Your cart is empty!');
            return;
        }

        if (!selectedAddressId) {
            alert('Please select a shipping address.');
            return;
        }

        if (!selectedBankId) {
            alert('Please select a payment option.');
            return;
        }

        const subtotal = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
        const grandTotal = subtotal; // Menggunakan subtotal sebagai grand total

        try {
            const token = localStorage.getItem("token");

            const response = await fetch('http://127.0.0.1:8000/api/auth/transactions/checkout', {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    address_id: selectedAddressId,
                    bank_id: selectedBankId,
                    grand_total: grandTotal,
                    cart,
                }),
            });

            const data = await response.json();

            if (response.ok && data.status === 201) {
                alert('Transaction successful! Transaction ID: ' + data.data.id);
                localStorage.removeItem("cart"); // Clear the cart
                resetPage(); // Reset page after successful transaction
                uploadProof(data.data.id); // Panggil fungsi upload bukti dengan ID transaksi
            } else {
                alert(`Transaction failed: ${data.message || 'An unknown error occurred'}`);
            }
        } catch (error) {
            console.error('Error during transaction:', error);
            alert('An error occurred. Please try again.');
        }
    });
}

// Fungsi untuk mereset halaman setelah transaksi selesai
function resetPage() {
    // Reset total and subtotal
    document.getElementById("subtotal").innerText = "0";
    document.getElementById("total-price").innerText = "0";

    // Clear the checkout items
    document.getElementById("checkout-items").innerHTML = "";

    // Clear selected address and bank
    document.getElementById("addressSelect").value = "";
    document.getElementById("bankSelect").value = "";

    // Clear address details section
    const addressDetails = document.getElementById('addressDetails');
    addressDetails.innerHTML = "<p>No address selected.</p>";

    // Clear bank details section
    document.getElementById('namaBank').textContent = '-';
    document.getElementById('nomorRekening').textContent = '-';
    document.getElementById('atasNama').textContent = '-';
}

// Fungsi untuk mengunggah bukti pembayaran
function setupProofUploadListener() {
    const imageUploadInput = document.getElementById("image-upload");

    imageUploadInput.addEventListener("change", async (event) => {
        const file = event.target.files[0];
        if (!file) return;

        const previewImage = document.getElementById("preview-image");
        const reader = new FileReader();

        reader.onload = (e) => {
            previewImage.src = e.target.result;
            previewImage.classList.remove("hidden");
        };

        reader.readAsDataURL(file);
    });
}

async function uploadProof(transactionId) {
    const fileInput = document.getElementById("image-upload");
    const file = fileInput.files[0];

    if (!file) {
        alert("Please upload proof of payment!");
        return;
    }

    const formData = new FormData();
    formData.append("proof", file);

    try {
        const token = localStorage.getItem("token");

        const response = await fetch(`http://127.0.0.1:8000/api/auth/transactions/${transactionId}/add-proof`, {
            method: "POST",
            headers: {
                'Authorization': `Bearer ${token}`,
            },
            body: formData,
        });

        const data = await response.json();

        if (response.ok && data.status === 200) {
            alert("Proof uploaded successfully!");
        } else {
            alert(`Failed to upload proof: ${data.message || 'An unknown error occurred'}`);
        }
    } catch (error) {
        console.error("Error uploading proof:", error);
        alert("An error occurred while uploading proof.");
    }
}




</script>
@endsection
