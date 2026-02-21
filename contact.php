<?php include("includes/header.php"); ?>

<div class="section">
<h2>Contact Us</h2>

<?php
if(isset($_POST['submit'])){
$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$data = "Name: $name | Email: $email | Message: $message \n";
file_put_contents("data/messages.txt",$data,FILE_APPEND);

echo "<p>Message sent successfully.</p>";
}
?>

<form method="POST">
<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email Address" required>
<textarea name="message" placeholder="Your Message" required></textarea>
<button type="submit" name="submit" class="btn">Send Message</button>
</form>

</div>

<?php include("includes/footer.php"); ?>