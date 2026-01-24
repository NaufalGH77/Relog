<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browsing Barang - Cards</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="components/navbar.css">
</head>
<style>
body, html {
            margin: 0;
            padding: 0;
            overflow-x: hidden; 
        }

        nav ul {
            font-weight: bold;
        }

        .navbar {
            margin: 0;
        }

        header {
            margin: 0;
            padding: 0;
        }

        footer {
            background-color: #240750;
        }

        /* Card Improvements */
        .card {
            height: 100%;
            display: flex;
            flex-direction: column;
            border: none;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 12px;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15) !important;
        }

        .card-body {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            padding: 20px;
        }

        .card-img-top {
            object-fit: contain;
            height: 200px;
            padding: 15px;
            background-color: #f8f9fa;
        }

        .card-title {
            font-weight: 600;
            color: #240750;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .card-text {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 15px;
            flex-grow: 1;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .price-section {
            margin: 15px 0;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .price-item {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            font-size: 0.95rem;
        }

        .price-item strong {
            color: #240750;
        }

        .price-item .price {
            color: #ff6b6b;
            font-weight: 600;
        }

        .stock-info {
            margin: 10px 0;
            padding: 8px;
            background-color: #f0f7ff;
            border-radius: 6px;
            font-size: 0.9rem;
            color: #0066cc;
        }

        .card-button {
            margin-top: 15px;
            padding: 10px;
            background-color: #240750;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s ease;
            width: 100%;
        }

        .card-button:hover {
            background-color: #1a0535;
            color: #ffdb59;
        }

        #productGrid .col-md-4 {
            display: flex;
        }

        #productGrid .card {
            width: 100%;
        }
</style>


</style>

<body class="bg-light">
    <!-- Navbar -->
    <?php include 'components/navbar_user.php'; ?>

  <!-- Browsing Barang Section -->
<div class="container mt-5">
    <div class="text-center mb-4">
        <h3>Telusuri Barang</h3>
    </div>
    <div class="d-flex justify-content-between mb-3">
        <input type="text" id="searchInput" class="form-control me-2" placeholder="Masukkan barang yang dicari" onkeyup="searchItems()" style="flex-grow: 1;">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" onclick="window.location.href='pemesananpage.php';" data-bs-target="#orderModal">Pesan</button>
    </div>
    <div class="text-center mb-3">
    <button type="button" class="btn btn-outline-primary btn-lg w-100" onclick="window.location.href='pembayaranpage.php';">
        Tata Cara Pembayaran
    </button>
</div>

    <div id="productGrid" class="row g-4">
        <!-- Cards will be populated here by JavaScript -->
    </div>
</div>

<script>
    // List of available images in gambar/produk folder
    const availableImages = [
        "17-o.jpg",
        "Container Box.jpg",
        "Conveyor Belt.jpg",
        "Crane Portable.jpg",
        "Forklift.jpg",
        "Genset Portable.png",
        "Green Modern Product Development Roadmap Presentation (1).png",
        "Palet plastik.jpg",
        "Pallet.jpg",
        "Rak.jpg",
        "Troli Barang.jpg",
        "Troli Barang.png",
        "Truk Box.jpg",
        "Whatsapp icon.jpg",
        "Wrap Plastic.jpg"
    ];

    // Function to find matching image based on product name
    function findMatchingImage(productName) {
        const productNameLower = productName.toLowerCase().trim();
        
        // Normalize product name by removing extra spaces
        const normalizedProductName = productNameLower.replace(/\s+/g, ' ');
        
        // Try to find exact or partial match
        for (let image of availableImages) {
            const imageName = image.toLowerCase();
            const imageNameWithoutExt = imageName.replace(/\.[^/.]+$/, '');
            
            // Check various matching strategies
            if (imageNameWithoutExt === normalizedProductName || 
                imageName.includes(normalizedProductName) || 
                normalizedProductName.includes(imageNameWithoutExt) ||
                imageNameWithoutExt.includes(normalizedProductName.replace(/\s+/g, ''))) {
                console.log(`Matched: "${productName}" with image "${image}"`);
                return image;
            }
        }
        
        console.warn(`No matching image found for product: "${productName}"`);
        return null;
    }

    async function loadBarangData() {
    try {
        const response = await fetch('get_barang.php'); // Fetch product data
        const products = await response.json(); // Parse the JSON response
        
        const productGrid = document.getElementById('productGrid');
        productGrid.innerHTML = ''; // Clear previous results if any
        
        const numberFormat = new Intl.NumberFormat('id-ID'); // Indonesian number format
        
        // Log all available images and products for debugging
        console.log('Available images:', availableImages);
        console.log('Products from database:', products.map(p => p.nama_barang));
        
        products.forEach(product => {
            // Creating a card for each product
            const card = document.createElement('div');
            card.classList.add('col-md-4');
            
            // Find matching image based on product name
            const matchedImage = findMatchingImage(product.nama_barang);
            const imagePath = matchedImage ? `gambar/produk/${matchedImage}` : 'gambar/Logo4.png';
            
            card.innerHTML = `
                <div class="card shadow-sm">
                    <img src="${imagePath}" class="card-img-top" alt="${product.nama_barang}" onerror="this.src='gambar/Logo4.png';">
                    <div class="card-body">
                        <div>
                            <h5 class="card-title">${product.nama_barang}</h5>
                            <p class="card-text">${product.deskripsi_barang}</p>
                        </div>
                        
                        <div class="price-section">
                            <div class="price-item">
                                <strong>Beli:</strong>
                                <span class="price">Rp ${numberFormat.format(product.harga_barang_beli)}</span>
                            </div>
                            <div class="price-item">
                                <strong>Rental/hari:</strong>
                                <span class="price">Rp ${numberFormat.format(product.harga_barang_rental)}</span>
                            </div>
                        </div>
                        
                        <div class="stock-info">
                            📦 Tersedia: ${product.jumlah_barang} unit
                        </div>
                        
                        <button class="card-button" onclick="window.location.href='pemesananpage.php';">
                            🛒 Pesan Sekarang
                        </button>
                    </div>
                </div>
            `;
            productGrid.appendChild(card); // Add card to the grid
        });
    } catch (error) {
        console.error('Gagal memuat data barang:', error);
    }
}

    // Search function for filtering items dynamically
    function searchItems() {
        const searchQuery = document.getElementById('searchInput').value.toLowerCase();
        const cards = document.querySelectorAll('#productGrid .card');
        
        cards.forEach(card => {
            const cardTitle = card.querySelector('.card-title').textContent.toLowerCase();
            if (cardTitle.includes(searchQuery)) {
                card.style.display = 'block'; // Show card if matched
            } else {
                card.style.display = 'none'; // Hide card if no match
            }
        });
    }

    
    // Load product data when the page is loaded
    window.onload = loadBarangData;
</script>
