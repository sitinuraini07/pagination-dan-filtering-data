// contoh implementasi where()

// Mengambil semua produk dengan harga lebih dari 100
$products = Product::where('price', '>', 100)->get();

// Mengambil semua artikel yang diterbitkan pada tanggal 2023-01-01
$articles = Article::where('published_ot', '2023-01-01')->get();