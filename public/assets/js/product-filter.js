
        const apiURL = "http://127.0.0.1:8000/api/products/category/vegetable"; // URL API Anda
        let selectedCategory = ""; // Menyimpan kategori yang dipilih

        // Fungsi untuk toggle menu kategori
        function toggleCategoryMenu() {
            const menu = document.getElementById("sub-menu-category");
            menu.classList.toggle("hidden");
        }

        // Fungsi ketika kategori dipilih
        function selectCategory(category) {
            selectedCategory = category;
            document.getElementById("selected-category").innerText = category.charAt(0).toUpperCase() + category.slice(1);
            fetchProducts(); // Ambil data produk sesuai kategori
            toggleCategoryMenu(); // Tutup menu kategori
        }

        // Fungsi untuk fetch produk dari API
        async function fetchProducts() {
            try {
                const response = await fetch(apiURL);
                const result = await response.json();
                if (result.status === 200) {
                    displayProducts(result.data);
                } else {
                    console.error("Gagal mengambil data produk.");
                }
            } catch (error) {
                console.error("Error fetching products:", error);
            }
        }

        // Fungsi untuk menampilkan produk
        function displayProducts(products) {
            const productList = document.getElementById("product-list");
            productList.innerHTML = ""; // Kosongkan daftar produk sebelumnya

            // Filter produk berdasarkan kategori
            const filteredProducts = selectedCategory
                ? products.filter(product => product.type === selectedCategory)
                : products;

            if (filteredProducts.length === 0) {
                productList.innerHTML = "<p class='col-span-3'>No products found for this category.</p>";
                return;
            }

            // Tampilkan produk dalam HTML
            filteredProducts.forEach(product => {
                const productHTML = `
                    <div class="border border-gray-200 rounded-lg p-4 text-center shadow-sm">
                        <img src="${product.product_pics[0]?.path}" alt="${product.name}" class="mb-3 mx-auto h-32 object-cover" />
                        <h4 class="font-bold">${product.name}</h4>
                        <p class="text-sm text-gray-600 mb-2">${product.description}</p>
                        <p class="text-green-600 font-semibold">Rp ${parseFloat(product.price).toLocaleString()}</p>
                    </div>
                `;
                productList.innerHTML += productHTML;
            });
        }

        // Fungsi untuk search produk berdasarkan nama
        function searchProducts() {
            const searchValue = document.getElementById("search-input").value.toLowerCase();
            fetch(apiURL)
                .then(response => response.json())
                .then(result => {
                    if (result.status === 200) {
                        const filtered = result.data.filter(product =>
                            product.name.toLowerCase().includes(searchValue)
                        );
                        displayProducts(filtered);
                    }
                })
                .catch(error => console.error("Error searching products:", error));
        }

        // Fetch semua produk saat halaman pertama kali dimuat
        fetchProducts();
