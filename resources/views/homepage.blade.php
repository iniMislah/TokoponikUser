@extends("layouts.base")

@section("content")
<!-- Slider -->
<div class="slider-block style-nine lg:h-[480px] md:h-[400px] sm:h-[320px] h-[280px] w-full">
    <div class="container lg:pt-5 flex justify-center h-full w-full">
        <div class="slider-main lg:pl-5 h-full w-full">
            <div class="swiper swiper-slider h-full relative rounded-2xl overflow-hidden">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="slider-item h-full w-full flex items-center bg-surface relative">
                            <div class="text-content md:pl-16 pl-5 basis-1/2">
                                <div class="text-sub-display"></div>
                                <div class="heading1 md:mt-5 mt-2"></div>

                            </div>
                            <div class="sub-img absolute xl:w-[1000%] sm:w-[1000%] w-[100%] xl:right-[500px] sm:right-[50px] -right-5 bottom-0">
                                <img src="./assets/images/gambarr.jpg" alt="bg9-1" class="w-full" />
                            </div>
                        </div>
                    </div>
                     <div class="swiper-slide">
                        <div class="slider-item h-full w-full flex items-center bg-surface relative">
                            <div class="text-content md:pl-16 pl-5 basis-1/2">
                                <div class="text-sub-display"></div>
                                <div class="heading1 md:mt-5 mt-2"></div>

                            </div>
                            <div class="sub-img absolute xl:w-[1000%] sm:w-[1000%] w-[100%] xl:right-[500px] sm:right-[50px] -right-5 bottom-0">
                                <img src="./assets/images/kendala.jpg" alt="bg9-1" class="w-full" />
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="slider-item h-full w-full flex items-center bg-[#E4EADD] relative">
                            <div class="text-content md:pl-16 pl-5 basis-1/2">
                                <div class="text-sub-display"></div>
                                <div class="heading1 md:mt-5 mt-2"></div>

                            </div>
                            <div class="sub-img absolute xl:w-[1000%] sm:w-[1000%] w-[100%] xl:right-[500px] sm:right-[50px] -right-5 bottom-0">
                                <img src="./assets/images/rumah.jpg" alt="bg9-1" class="w-full" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Produk -->
<div class="tab-features-block filter-prodduct-block md:pt-20 pt-10">
    <div class="container">
        <div class="heading flex flex-col items-center text-center">
            <div class="menu-tab bg-surface rounded-2xl"></div>
        </div>
        <div id="homepage-product-container" class="list-product" style="display: flex; flex-wrap: wrap; gap: 30px; justify-content: center;">
            <!-- Produk akan dirender di sini -->
        </div>
    </div>
</div>


<!-- News Insight -->
<div class="news-block md:pt-16 pt-10 bg-surface">
    <div class="container mx-auto px-4">
        <div class="heading flex flex-col items-center text-center mb-8">
            <h2 class="heading3">News Insight</h2>
            <p class="text-secondary2 mt-2">Stay updated with our latest news</p>
        </div>
        <div id="news-container"
            class="list-blog grid lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-6 justify-items-stretch items-stretch">
            <!-- News items will be rendered here by JavaScript -->
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="./assets/js/phosphor-icons.js"></script>
<script src="./assets/js/swiper-bundle.min.js"></script>
<script src="./assets/js/main.js"></script>
<script>
 async function fetchHomepageProducts() {
    try {
        var token = localStorage.getItem("token");
        const response = await fetch('http://127.0.0.1:8000/api/products', {
            method: 'GET',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            }
        });

        const result = await response.json();
        // Tambahkan log untuk melihat struktur data
        console.log("API Response:", result);

        if (result.status === 200 && Array.isArray(result.data)) {
            renderHomepageProducts(result.data);
        } else {
            console.error("Failed to fetch product data.");
        }
    } catch (error) {
        console.error("Error fetching data:", error);
    }
}

function renderHomepageProducts(products) {
    const productContainer = document.getElementById('homepage-product-container');
    productContainer.innerHTML = '';

    let wishlist = JSON.parse(localStorage.getItem("wishlistStore")) || [];
    let wishlistIds = wishlist.map(item => item.id);

    products.forEach(product => {
        // Ambil URL gambar dari product_pics atau gunakan fallback
        const imageUrl = (product.product_pics.length > 0 ? product.product_pics[0].path : '/assets/images/default.png');
        const formattedPrice = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(product.price);

        const productItem = `
        <a href="/homepage/${product.id}" style="width:300px" class="product-item" data-item="1">
            <div class="product-main cursor-pointer block">
                <div class="product-thumb bg-white relative overflow-hidden rounded-2xl">
                    <div class="list-action-right absolute top-3 right-3 max-lg:hidden">
                        <div data-product='${JSON.stringify(product)}'
                            class="${wishlistIds.includes(product.id) ? 'active' : ''} add-wishlist-btn w-[32px] h-[32px] flex items-center justify-center rounded-full bg-white duration-300 relative">
                            <div class="tag-action bg-black text-white caption2 px-1.5 py-0.5 rounded-sm">
                                Add To Wishlist
                            </div>
                            <i class="${wishlistIds.includes(product.id) ? 'ph-fill' : 'ph'} ph-heart text-lg"></i>
                        </div>
                    </div>
                    <div class="product-img w-full h-full aspect-[3/4]">
                        <img class="w-full h-full object-cover duration-700"
                             src="${imageUrl}"
                             alt="${product.name}"
                             onerror="this.onerror=null; this.src='/assets/images/default.png';">
                    </div>
                </div>
                <div class="product-infor mt-4 lg:mb-7">
                    <div class="product-name text-title duration-300">${product.name}</div>
                    <div class="product-description text-secondary2">${product.description}</div>
                    <div class="product-price-block flex items-center gap-2 flex-wrap mt-1 duration-300 relative z-[1]">
                        <div class="product-price text-title">${formattedPrice}</div>
                    </div>
                </div>
            </div>
        </a>`;

        productContainer.innerHTML += productItem;
    });
}

    fetchHomepageProducts();
</script>
<script>
async function fetchNews() {
    try {
        const token = localStorage.getItem("token"); // Ambil token dari localStorage
        const response = await fetch('http://127.0.0.1:8000/api/news', {
            method: 'GET',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            }
        });

        alert('adaaa')

        const result = await response.json();
        console.log("News API Response:", result); // Debugging seluruh respons API

        // Pastikan respons API valid
        if (result.status === 200 && Array.isArray(result.data)) {
            renderNews(result.data);
        } else {
            console.error("Failed to fetch news data:", result.message || "Unknown error");
        }
    } catch (error) {
        console.error("Error fetching news:", error);
    }
}

// Fungsi untuk menampilkan berita
function renderNews(newsItems) {
    const newsContainer = document.getElementById('news-container');
    newsContainer.innerHTML = ''; // Hapus konten sebelumnya

    console.log("News Items:", newsItems); // Debugging data awal

    newsItems.forEach(news => {
        // Periksa apakah data blog_pics valid
        const blogPics = (news && news.blog_pics && Array.isArray(news.blog_pics)) ? news.blog_pics : [];
        const imageUrl = (blogPics.length > 0 && blogPics[0].pic_path)
            ? blogPics[0].pic_path
            : '/assets/images/default.png';


        console.log("News:", news); // Debug setiap item berita
        console.log("Blog Pics:", blogPics); // Debug array gambar
        console.log("Image URL:", imageUrl); // Debug URL gambar

        // Buat HTML untuk setiap item berita
        const newsItem = `
            <div class="news-item flex flex-col bg-white rounded-lg shadow-md overflow-hidden">
                <img src="${imageUrl}"
                     alt="${news.title || 'News Image'}"
                     class="w-full h-[200px] object-cover"
                     onerror="this.onerror=null; this.src='/assets/images/slider/bg9-1.png';"> <!-- Fallback gambar -->
                <div class="p-4 flex flex-col justify-between h-full">
                    <h3 class="text-lg font-semibold text-title truncate">${news.title || 'Untitled'}</h3>
                    <p class="mt-2 text-secondary2 text-sm">${news.description || 'No description available.'}</p>
                    <a href="/news/${news.id}" class="mt-auto text-button-primary text-sm font-semibold">Read More</a>
                </div>
            </div>
        `;

        // Tambahkan item ke dalam container
        newsContainer.innerHTML += newsItem;
    });
}
</script>
@endsection
