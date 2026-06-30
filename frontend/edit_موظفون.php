**edit_موظفون.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get the ID from URL
$id = $_GET['id'];

// Fetch the existing record details
$data = json_decode(file_get_contents('../backend/موظفون.php?id=' . $id), true);

// Check if data exists
if (empty($data)) {
    echo 'Error: Record not found';
    exit;
}

// Set the page title
$page_title = 'تعديل موظف';

// Include the header
include 'header.php';

?>

<!-- Main content -->
<main class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-3xl font-bold leading-tight text-slate-900 mb-4"><?= $page_title ?></h1>

    <!-- Form -->
    <form id="edit-form" class="bg-white rounded-lg shadow-md p-4">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">الاسم</label>
                <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-sm text-slate-700 bg-white border border-slate-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="<?= $data['name'] ?>">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" class="block w-full px-4 py-2 text-sm text-slate-700 bg-white border border-slate-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="<?= $data['email'] ?>">
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700">رقم الهاتف</label>
                <input type="tel" id="phone" name="phone" class="block w-full px-4 py-2 text-sm text-slate-700 bg-white border border-slate-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="<?= $data['phone'] ?>">
            </div>
            <div>
                <label for="position" class="block text-sm font-medium text-slate-700">الوظيفة</label>
                <input type="text" id="position" name="position" class="block w-full px-4 py-2 text-sm text-slate-700 bg-white border border-slate-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="<?= $data['position'] ?>">
            </div>
        </div>

        <!-- Submit button -->
        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">تعديل</button>
    </form>
</main>

<!-- JavaScript -->
<script>
    // Fetch the existing record details
    fetch('../backend/موظفون.php?id=<?= $id ?>')
        .then(response => response.json())
        .then(data => {
            // Populate the form fields
            document.getElementById('name').value = data.name;
            document.getElementById('email').value = data.email;
            document.getElementById('phone').value = data.phone;
            document.getElementById('position').value = data.position;
        })
        .catch(error => console.error(error));

    // Submit form via AJAX
    document.getElementById('edit-form').addEventListener('submit', event => {
        event.preventDefault();

        // Get the form data
        const formData = new FormData(event.target);

        // Send the PUT request
        fetch('../backend/موظفون.php', {
            method: 'PUT',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                // Redirect to list page
                window.location.href = 'list_<?= $mod_slug ?>.php';
            })
            .catch(error => console.error(error));
    });
</script>

<?php
// Include the footer
include 'footer.php';
?>


**header.php**

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body>
    <!-- Main content -->
    <main>
        <?= $content ?>
    </main>
</body>
</html>


**footer.php**

</body>
</html>


**backend/موظفون.php**

<?php
// Check if the ID is set
if (!isset($_GET['id'])) {
    echo 'Error: ID not set';
    exit;
}

// Get the ID
$id = $_GET['id'];

// Connect to the database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the record details
$sql = "SELECT * FROM موظفون WHERE id = '$id'";
$result = $conn->query($sql);

// Check if record exists
if ($result->num_rows > 0) {
    // Get the record details
    $row = $result->fetch_assoc();
    echo json_encode($row);
} else {
    echo 'Error: Record not found';
}

// Close the connection
$conn->close();
?>