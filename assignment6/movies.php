
<?php
error_reporting(E_ALL);
ini_set('display_errors', 'on');
$servername = "avl.cs.unca.edu";
$username = "awilli43";
$password = "RegulatorGorgeous";
$database = "csci338fal26";

//Create connection
$conn = new mysqli($servername, $username, $password, $database);

//Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

//Create table
$table_name = "autumnw_movies";
$sql = "CREATE TABLE IF NOT EXISTS $table_name (
    id INT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    release_year INT,
    language VARCHAR(50),
    genre VARCHAR(50)
)";

if ($conn->query($sql) === TRUE) {
    echo "Table $table_name created or already exists\n";
} else {
    die("Error creating table: " . $conn->error);
}

//Insert 10 records
$movies = [
    [1, 'The Shawshank Redemption', 1994, 'English', 'Drama'],
    [2, 'The Godfather', 1972, 'English', 'Crime'],
    [3, 'Parasite', 2019, 'Korean', 'Thriller'],
    [4, 'Seven Samurai', 1954, 'Japanese', 'Action'],
    [5, 'Amélie', 2001, 'French', 'Romance'],
    [6, 'City of God', 2002, 'Portuguese', 'Crime'],
    [7, 'Pan\'s Labyrinth', 2006, 'Spanish', 'Fantasy'],
    [8, 'Cinema Paradiso', 1988, 'Italian', 'Drama'],
    [9, 'Oldboy', 2003, 'Korean', 'Action'],
    [10,'The Intouchables', 2011, 'French', 'Comedy']
];

$stmt = $conn->prepare("INSERT IGNORE INTO $table_name (id, name, release_year, language, genre) VALUES (?, ?, ?, ?, ?)");

foreach ($movies as $movie) {
    $stmt->bind_param("isiss", $movie[0], $movie[1], $movie[2], $movie[3], $movie[4]);
    $stmt->execute();
}
echo "Inserted 10 records.\n";

// 1. Select and print all records
echo "<h1>--- All Movies ---</h1>";
$result = $conn->query("SELECT * FROM $table_name");
while($row = $result->fetch_assoc()) {
echo "<ul>";
    echo "<li>ID: {$row['id']} | Name: {$row['name']} | Year: {$row['release_year']} | Lang: {$row['language']} | Genre: {$row['genre']}</li>";
echo "</ul>";
}

// 2. Movies released before 2000
echo "<h1>--- Movies released before 2000 ---</h1>";
$result = $conn->query("SELECT * FROM $table_name WHERE release_year < 2000");
while($row = $result->fetch_assoc()) {
    echo "<ul>";
    echo "<li>Name: {$row['name']} | Year: {$row['release_year']}</li>";
    echo "</ul>";
}

// 3. Movie names not in English
echo "<h1>--- Non-English Movies ---</h1>";
$result = $conn->query("SELECT name FROM $table_name WHERE language != 'English'");
while($row = $result->fetch_assoc()) {
    echo "<ul>";
    echo "<li>Name: {$row['name']}</li>";
    echo "</ul>";
}

// 4. Delete movies released before 1980
echo "<h1>--- Deleting movies released before 1980... ---</h1>";
$conn->query("DELETE FROM $table_name WHERE release_year < 1980");
echo "Records deleted.\n";

//Final list
echo "<h1>--- Final Movie List ---</h1>";
$result = $conn->query("SELECT * FROM $table_name");
while($row = $result->fetch_assoc()) {
    echo "<ul>";
    echo "<li>Name: {$row['name']} | Year: {$row['release_year']}</li>";
    echo "</ul>";
}

$conn->close();
?>
