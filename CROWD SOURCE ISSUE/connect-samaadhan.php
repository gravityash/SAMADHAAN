<?php
$fullname = $_POST['name'];
$authority = $_POST['authority'];
$address = $_POST['address'];
$issue = $_POST['issue'];
$peopleaffected = $_POST['numPeople'];

$proof = $_FILES['proof']['name'];
$tmp = explode(".", $proof);
$newfilename = round(microtime(true)) . '.' . end($tmp);
$upload_dir = "uploads/"; 
$upload_path = $upload_dir . $newfilename;

if (move_uploaded_file($_FILES['proof']['tmp_name'], $upload_path)) {
    $conn = new mysqli('localhost', 'gravity', '1234', 'greivences', 3307);

    if ($conn->connect_error) {
        die('Connection failed: ' . $conn->connect_error);
    } else {
        $stmt = $conn->prepare("INSERT INTO problem (`fullname`, `authority`, `address`, `issue`, `peopleaffected`, `proof`) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt === false) {
            die('Prepare failed: ' . $conn->error);
        }
        $stmt->bind_param("ssssss", $fullname, $authority, $address, $issue, $peopleaffected, $newfilename);
        $stmt->execute();
        echo "Grevience Registered!!!";
        echo "Thank you for making a better BHARAT";
        $stmt->close();
        $conn->close();
    }
} else {
    echo "File upload failed.";
}
?>
