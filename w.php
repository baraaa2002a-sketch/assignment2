<form method="post">
    <label>أدخل كلمة المرور:</label>
    <input type="password" name="password" required>
    <br><br>
    <button type="submit" name="hash">Hashing</button>
    <button type="submit" name="verify">Verify</button>
</form>
<?php
$stored_hash = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST["password"];
    $stored_hash = password_hash($password, PASSWORD_BCRYPT);

    if (isset($_POST["hash"])) {
        echo "<p><b>Hashed Password:</b> $stored_hash</p>";
    }
    if (isset($_POST["verify"])) {
        if (password_verify($password, $stored_hash)) {
            echo "Match" ;
            } else {
                echo "NO Match" ;
        }
    }
}
?>