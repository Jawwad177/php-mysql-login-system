<?php
echo "Trying to connect...<br>";


include("db/dp.php");

if ($conn) {
    echo "<h2 style='color: green;'>✅ Connected successfully to the database!</h2>";
} else {
    echo "<h2 style='color: red;'>❌ Connection failed.</h2>";
}
?>
