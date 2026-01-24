<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browsing Barang - Cards</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

        .card {
    height: 100%; 
}

.card {
    height: 100%; 
}

.card-body {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
}

.card-img-top {
    object-fit: contain;
    height: 200px;
    margin-top: 15px; 
    margin-bottom: 15px; 
    display: block; 
    margin-left: auto;
    margin-right: auto; 
}

#productGrid .col-md-4 {
    display: flex;
    justify-content: space-between;
}

#productGrid .card {
    flex: 1; 
    display: flex;
    flex-direction: column;
}


</style>

<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #240750;">
        <div class="container">
            <a class="nav-link" href="homepage.php">
                <img src="gambar/Logo4.png" width="150" alt="ReLog Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="homepage.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="browsingbarangpage.php">Product</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="aboutuspage.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="loginpage.php">Sign In</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="historypage.php">History</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profilepage.php">Profile</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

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
                        <h5 class="card-title">${product.nama_barang}</h5>
                        <p class="card-text">${product.deskripsi_barang}</p>
                        <p><strong>Harga beli: </strong>Rp ${numberFormat.format(product.harga_barang_beli)}</p>
                        <p><strong>Harga rental: </strong>Rp ${numberFormat.format(product.harga_barang_rental)}</p>
                        <p><strong>Jumlah Tersedia: </strong>${product.jumlah_barang}</p>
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
