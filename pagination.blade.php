// menggunakan query builder
$users = DB::table('users')->paginate(15);

// Menggunakan Eloquent
$users = User::paginate(15);


// ini hanya metode nya