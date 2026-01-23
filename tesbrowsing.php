<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browsing Barang</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="headernfooter3.css">
</head>

<body class="bg-#f8f8ee">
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
                        <a class="nav-link active" aria-curent="page" href="browsingbarangpage.php">Product</a>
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
            <h3 id="nav1">Telusuri Barang</h3>
        </div>
        <div class="mb-3">
            <input type="text" id="searchInput" class="form-control" placeholder="Masukkan barang yang dicari"
                onkeyup="searchItems()">
        </div>
        <ul id="resultsList" class="list-group results"></ul>
    </div>

    <!-- Pesan Button -->
    <div class="container text-end mt-4">
        <button type="button" id="pesan" class="btn" onclick="Pindahpemesanan()">Pesan</button>
    </div>

    <!-- Modal for Product Description -->
    <div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productModalLabel">Product Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img id="modalImage" src="" alt="Product Image" class="img-fluid mb-3">
                    <p id="modalDescription"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-#240750 text-light text-center py-3">
        <p>2024 ReLog. All rights reserved.</p>
    </footer>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function Pindahpemesanan() {
            window.location.href = "pemesananpage.php";
        }

        const items = [
            { name: "Forklift", img: "gambar/forklift.png", description: "Forklift digunakan untuk mengangkat dan memindahkan barang berat." },
            { name: "Troli Barang", img: "gambar/Troli Barang.png", description: "Troli barang digunakan untuk membawa barang ringan." },
            { name: "Konveyor", img: "gambar/konveyor.png", description: "Konveyor digunakan untuk memindahkan barang di jalur produksi." },
            { name: "Box Kontainer Plastik", img: "gambar/boxplastik.jpeg", description: "Box plastik untuk menyimpan barang." },
            { name: "Kardus", img: "gambar/kardus.jpeg", description: "Kardus digunakan untuk mengemas barang." },
            { name: "Box Kontainer Kayu", img: "gambar/boxkayu.png", description: "Box kayu untuk menyimpan barang berat." }
        ];
        const resultsList = document.getElementById('resultsList');

        // Function to display all items initially
        function displayAllItems() {
            resultsList.innerHTML = ''; // Clear previous content
            items.forEach(item => {
                const li = document.createElement('li');
                li.className = "list-group-item d-flex align-items-center";

                const img = document.createElement('img');
                img.src = item.img;
                img.alt = item.name;
                img.className = "me-3";
                img.style.width = "50px";
                img.style.height = "50px";

                li.appendChild(img);
                li.appendChild(document.createTextNode(item.name));

                li.onclick = () => showProductDetails(item);

                resultsList.appendChild(li);
            });
        }

        // Function to show product details in modal
        function showProductDetails(item) {
            document.getElementById('modalImage').src = item.img;
            document.getElementById('productModalLabel').innerText = item.name;
            document.getElementById('modalDescription').innerText = item.description;

            const modal = new bootstrap.Modal(document.getElementById('productModal'));
            modal.show();
        }

        // Function to filter and display search results
        function searchItems() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            resultsList.innerHTML = ''; // Clear previous results

            const filteredItems = items.filter(item => item.name.toLowerCase().includes(input));

            filteredItems.forEach(item => {
                const li = document.createElement('li');
                li.className = "list-group-item d-flex align-items-center";

                const img = document.createElement('img');
                img.src = item.img;
                img.alt = item.name;
                img.className = "me-3";
                img.style.width = "50px";
                img.style.height = "50px";

                li.appendChild(img);
                li.appendChild(document.createTextNode(item.name));

                li.onclick = () => showProductDetails(item);

                resultsList.appendChild(li);
            });

            if (filteredItems.length === 0) {
                const noResultMessage = document.createElement('li');
                noResultMessage.className = "list-group-item text-center";
                noResultMessage.textContent = 'No items found';
                resultsList.appendChild(noResultMessage);
            }
        }

        // Display all items when the page loads
        window.onload = displayAllItems;
    </script>
</body>

</html>
