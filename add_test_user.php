<?php
include('db/dp.php'); 


$plain_password = 'test1234'; 


$hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);


$sql = "INSERT INTO client_info (
            client_id, email, address, city, province, postalcode, 
            first_name, last_name, password, user_name
        ) VALUES (
            999, 'ben.kam@algomau.ca', '24 Queen St. East', 'Brampton', 'Ontario', 'L6V 1A3',
            'Ben', 'Kam', '$hashed_password', 'benkam'
        )";

if (mysqli_query($conn, $sql)) {
    echo "✅ User inserted successfully!";
} else {
    echo "❌ Error: " . mysqli_error($conn);
}
?>
