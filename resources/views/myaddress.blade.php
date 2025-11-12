@extends('layouts.base')

@section("content")
<div class="container">
    <div class="header">
        <h2><strong>Daftar Alamat</strong></h2>
    </div>
    <div class="tabs">
        <button class="tab active">Semua Alamat</button>
    </div>
    <button class="add-address" id="open-modal">Tambah Alamat Baru</button>
    <div id="address-list"></div>
</div>

<!-- Modal Address -->
<div id="modal-address" class="modal hidden">
    <div class="modal-content py-6">
        <div class="modal-header px-6 pb-3 flex items-center justify-between relative">
            <h3 class="heading5">Tambah Alamat Baru</h3>
            <button class="close-btn absolute right-6 top-0 w-6 h-6 rounded-full bg-surface flex items-center justify-center duration-300 cursor-pointer hover:bg-black hover:text-white">
                &#x2716;
            </button>
        </div>
        <div class="modal-body px-6">
            <form id="address-form">
                <div class="grid sm:grid-cols-2 gap-4 gap-y-5 mt-5">
                    <!-- First Name -->
                    <div class="first-name">
                        <label for="billingFirstName" class="caption1 capitalize">First Name <span class="text-red">*</span></label>
                        <input class="border-line mt-2 px-4 py-3 w-full rounded-lg" id="billingFirstName" type="text" required />
                    </div>

                    <!-- Last Name -->
                    <div class="last-name">
                        <label for="billingLastName" class="caption1 capitalize">Last Name <span class="text-red">*</span></label>
                        <input class="border-line mt-2 px-4 py-3 w-full rounded-lg" id="billingLastName" type="text" required />
                    </div>

                    <!-- Note -->
                    <div class="note">
                        <label for="billingNote" class="caption1 capitalize">Note (optional)</label>
                        <input class="border-line mt-2 px-4 py-3 w-full rounded-lg" id="billingNote" type="text" />
                    </div>

                    <!-- Province -->
                    <div class="province">
                        <label for="billingProvince" class="caption1 capitalize">Province / Provinsi <span class="text-red">*</span></label>
                        <input class="border-line mt-2 px-4 py-3 w-full rounded-lg" id="billingProvince" type="text" required />
                    </div>

                    <!-- Street Address -->
                    <div class="street">
                        <label for="billingStreet" class="caption1 capitalize">Street Address <span class="text-red">*</span></label>
                        <input class="border-line mt-2 px-4 py-3 w-full rounded-lg" id="billingStreet" type="text" required />
                    </div>

                    <!-- City -->
                    <div class="city">
                        <label for="billingCity" class="caption1 capitalize">Town / Kota <span class="text-red">*</span></label>
                        <input class="border-line mt-2 px-4 py-3 w-full rounded-lg" id="billingCity" type="text" required />
                    </div>

                    <!-- Subdistrict -->
                    <div class="subdistrict">
                        <label for="billingSubdistrict" class="caption1 capitalize">Subdistrict / Kecamatan <span class="text-red">*</span></label>
                        <input class="border-line mt-2 px-4 py-3 w-full rounded-lg" id="billingSubdistrict" type="text" required />
                    </div>

                    <!-- Postcode -->
                    <div class="postcode">
                        <label for="billingZip" class="caption1 capitalize">Postcode <span class="text-red">*</span></label>
                        <input class="border-line mt-2 px-4 py-3 w-full rounded-lg" id="billingZip" type="text" required />
                    </div>
                </div>
                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary w-full mt-4">Add Address</button>
            </form>
        </div>
    </div>
</div>

<style>
.hidden {
    display: none !important;
}
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}
.modal-content {
    background: white;
    width: 90%;
    max-width: 600px;
    border-radius: 8px;
    overflow: hidden;
}
</style>

<script>
    document.getElementById('open-modal').addEventListener('click', function () {
        document.getElementById('modal-address').classList.remove('hidden');
    });

    document.querySelector('.close-btn').addEventListener('click', function () {
        document.getElementById('modal-address').classList.add('hidden');
    });

    document.getElementById('address-form').addEventListener('submit', function (event) {
        event.preventDefault();

        const firstName = document.getElementById('billingFirstName').value.trim();
        const lastName = document.getElementById('billingLastName').value.trim();
        const note = document.getElementById('billingNote').value.trim();
        const province = document.getElementById('billingProvince').value.trim();
        const street = document.getElementById('billingStreet').value.trim();
        const city = document.getElementById('billingCity').value.trim();
        const subdistrict = document.getElementById('billingSubdistrict').value.trim();
        const postcode = document.getElementById('billingZip').value.trim();


        // Check if mandatory fields are filled
        if (!firstName || !lastName || !province || !street || !city || !subdistrict || !postcode) {
            alert("Please fill in all required fields.");
            return;
        }

        // Create address object
        const receiverName = `${firstName} ${lastName}`;
        const addressCard = document.createElement('div');
        addressCard.classList.add('address-card');
        addressCard.innerHTML = `
            <div class="address-header">
                <span><strong>${receiverName}</strong></span>
                <span class="badge">${note}</span>
            </div>
            <p class="phone">${province}, ${city}, ${subdistrict}, ${postcode}</p>
            <p class="address">${street}</p>
            <div class="address-footer">
                <div class="actions">
                    <button class="edit-button">Ubah Alamat</button>
                </div>
            </div>
        `;

        // Append the address card to the list
        document.getElementById('address-list').appendChild(addressCard);

        // Close modal and reset form
        document.getElementById('modal-address').classList.add('hidden');

        addAddress({
            receiver_name: document.getElementById("billingFirstName").value + " " + document.getElementById("billingLastName").value,
        address: document.getElementById("billingStreet").value,
        district: document.getElementById("billingCity").value,
        subdistrict: document.getElementById("billingSubdistrict").value,
        province: document.getElementById("billingProvince").value,
        post_code: document.getElementById("billingZip").value,
        note: document.getElementById("billingNote").value,
        });
        document.getElementById('address-form').reset();
    });
</script>

@endsection

@section('js')
<script src="./assets/js/phosphor-icons.js"></script>
<script src="./assets/js/swiper-bundle.min.js"></script>
<script src="./assets/js/main.js"></script>
<script src="{{ url('assets/js/myaccount.js') }}"></script>
@endsection
