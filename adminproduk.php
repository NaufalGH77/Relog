<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk Admin</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="headernfooter3.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
        }
        header {
            text-align: center;
            margin-bottom: 20px;
        }
        nav {
            background-color: #240750;
        }
        nav a {
            color: white;
        }
        nav a:hover {
            color: #ffdb59;
        }
        .container {
            margin-top: 30px;
        }
        .logout {
            color: red;
            font-weight: bold;
        }
        .table th, .table td {
            text-align: center;
        }
        .actions button {
            padding: 5px 10px;
            margin: 2px;
            cursor: pointer;
        }
        .actions .edit {
            background-color: #4CAF50;
            color: white;
        }
        .actions .delete {
            background-color: red;
            color: white;
        }
        footer {
            background-color: #240750;
            color: white;
            text-align: center;
            padding: 10px 0;
            position: relative;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="adminproduk.php">
                <img src="gambar/Logo4.png" width="150" alt="ReLog Logo">
            </a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="adminproduk.php">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="adminkonfirm.php">Konfirmasi Pemesanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link logout" href="adminlogin.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <header>
            <h1>Kelola Produk</h1>
        </header>

        <!-- Form Tambah/Edit Produk -->
        <form id="productForm" enctype="multipart/form-data" class="mb-4">
            <input type="hidden" id="id_barang" name="id_barang">
            <input type="text" id="nama_barang" name="nama_barang" placeholder="Nama Barang" class="form-control" required>
            <input type="text" id="deskripsi_barang" name="deskripsi_barang" placeholder="Deskripsi Barang" class="form-control" required>
            <input type="number" id="harga_barang_beli" name="harga_barang_beli" placeholder="Harga Barang Beli" class="form-control" required>
            <input type="number" id="harga_barang_rental" name="harga_barang_rental" placeholder="Harga Sewa Barang per hari" class="form-control" required>
            <select id="kondisi" name="kondisi" class="form-control" required>
                <option value="">Pilih Kondisi</option>
                <option value="Baru">Baru</option>
                <option value="Bekas">Bekas</option>
            </select>
            <input type="number" id="jumlah_barang" name="jumlah_barang" placeholder="Jumlah Barang" class="form-control" required>
            <input type="file" id="gambar_barang" name="gambar_barang" class="form-control">
            <button type="submit" class="btn btn-primary btn-block mt-3">Simpan</button>
        </form>
        
        <!-- Tabel Produk -->
        <table class="table table-hover table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>ID Barang</th>
                    <th>Nama Barang</th>
                    <th>Deskripsi</th>
                    <th>Harga Beli</th>
                    <th>Harga Sewa</th>
                    <th>Kondisi</th>
                    <th>Jumlah</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="productTable">
                <!-- Data Barang akan dimuat di sini -->
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <footer>
        <p>2024 ReLog. All rights reserved.</p>
    </footer>

    <script>
        const form = document.getElementById("productForm");
        const tableBody = document.getElementById("productTable");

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

        // Muat data barang dari database
        async function loadProducts() {
            const response = await fetch("get_products.php");
            const products = await response.json();

            tableBody.innerHTML = "";
            products.forEach(product => {
                const row = document.createElement("tr");
                // Find matching image based on product name
                const matchedImage = findMatchingImage(product.nama_barang);
                const imagePath = matchedImage ? `gambar/produk/${matchedImage}` : 'gambar/Logo4.png';
                
                row.innerHTML = `
                    <td>${product.id_barang}</td>
                    <td>${product.nama_barang}</td>
                    <td>${product.deskripsi_barang}</td>
                    <td>${product.harga_barang_beli}</td>
                    <td>${product.harga_barang_rental}</td>
                    <td>${product.kondisi}</td>
                    <td>${product.jumlah_barang}</td>
                    <td><img src="${imagePath}" alt="${product.nama_barang}" width="50" onerror="this.src='gambar/Logo4.png'" style="object-fit: contain;"></td>
                    <td class="actions">
                        <button class="edit btn btn-warning" onclick="editProduct(${product.id_barang})">Edit</button>
                        <button class="delete btn btn-danger" onclick="deleteProduct(${product.id_barang})">Hapus</button>
                    </td>
                `;
                tableBody.appendChild(row);
            });
        }

        // Tambah atau perbarui produk
        form.addEventListener("submit", async (e) => {
            e.preventDefault();
            const data = new FormData(form);
            const response = await fetch("save_product.php", {
                method: "POST",
                body: data,
            });

            if (response.ok) {
                alert("Data berhasil disimpan.");
                form.reset();
                loadProducts();
            } else {
                alert("Terjadi kesalahan.");
            }
        });

        // Edit produk
        async function editProduct(id) {
            const response = await fetch(`get_product.php?id=${id}`);
            const product = await response.json();

            document.getElementById("id_barang").value = product.id_barang;
            document.getElementById("nama_barang").value = product.nama_barang;
            document.getElementById("deskripsi_barang").value = product.deskripsi_barang;
            document.getElementById("harga_barang_beli").value = product.harga_barang_beli;
            document.getElementById("harga_barang_rental").value = product.harga_barang_rental;
            document.getElementById("kondisi").value = product.kondisi;
            document.getElementById("jumlah_barang").value = product.jumlah_barang;
        }

        // Hapus produk
        async function deleteProduct(id) {
            if (confirm("Yakin ingin menghapus data ini?")) {
                const response = await fetch(`delete_product.php?id=${id}`, {
                    method: "GET",
                });

                if (response.ok) {
                    alert("Data berhasil dihapus.");
                    loadProducts();
                } else {
                    alert("Terjadi kesalahan.");
                }
            }
        }

        // Load produk saat halaman dimuat
        window.onload = loadProducts;
    </script>

</body>
</html>
