@extends("layouts.base")
@section("head")

<div class="breadcrumb-block style-shared">
                <div class="breadcrumb-main bg-linear overflow-hidden">
                    <div class="container lg:pt-[134px] pt-24 pb-10 relative">
                        <div class="main-content w-full h-full flex flex-col items-center justify-center relative z-[1]">
                            <div class="text-content">
                                <div class="heading2 text-center">Add Proof</div>
                                <div class="link flex items-center justify-center gap-1 caption1 mt-3">
                                    <a href="index.html">Homepage</a>
                                    <i class="ph ph-caret-right text-sm text-secondary2"></i>
                                    <div class="text-secondary2 capitalize">Add Proof</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

<div class="addproof-block md:py-20 py-10">
    <div class="container">
        <div class="content-main flex max-lg:flex-col-reverse gap-y-10 justify-between">
            <div class="center lg:w-1/2">
                <div class="information mt-5">
                    <div class="heading5">Add Transaction Proof</div>
                    <div class="upload-section mt-5">
                        <div class="image-preview mb-4">
                            <img id="preview-image" src="#" alt="Your Image" class="hidden w-full h-auto"/>
                        </div>
                        <input type="file" id="image-upload" class="mb-4" accept="image/*" onchange="previewImage(event)">
                        <div class="button-group flex gap-4">
                            <button type="button" class="btn btn-secondary">Back</button>
                            <button type="submit" id="upload-button" class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                const apiUploadUrl = "http://127.0.0.1:8000/api/auth/transactions/2/add-proof"; // Ganti dengan endpoint API Anda
                const token = localStorage.getItem("token"); // Ambil token dari localStorage

                function previewImage(event) {
                    const reader = new FileReader();
                    reader.onload = function () {
                        const output = document.getElementById('preview-image');
                        output.src = reader.result;
                        output.classList.remove('hidden');
                    };
                    reader.readAsDataURL(event.target.files[0]);
                }

                document.getElementById('upload-button').addEventListener('click', async function (event) {
                    event.preventDefault();

                    const fileInput = document.getElementById('image-upload');
                    const file = fileInput.files[0];

                    if (!file) {
                        alert("Please select an image before saving.");
                        return;
                    }

                    const formData = new FormData();
                    formData.append('file', file);

                    try {
                        const response = await fetch(apiUploadUrl, {
                            method: 'POST',
                            headers: {
                                'Authorization': `Bearer ${token}`,
                            },
                            body: formData
                        });

                        const result = await response.json();
                        if (response.ok && result.status === 200) {
                            alert("Image uploaded successfully!");
                        } else {
                            alert(result.message || "Failed to upload image. Please try again.");
                            console.error("Upload error:", result);
                        }
                    } catch (error) {
                        console.error("Error uploading image:", error);
                        alert("An error occurred. Please try again later.");
                    }
                });
            </script>
        </div>
    </div>
</div>

@endsection
